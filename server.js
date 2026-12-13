const http = require('http');
const https = require('https');
const fs = require('fs');
const path = require('path');
const zlib = require('zlib');
const { spawn } = require('child_process');

// Global error boundaries to prevent server shutdown on unexpected socket disconnects or pipe errors
process.on('uncaughtException', (err) => {
  console.error('[server] Uncaught Exception:', err && err.message ? err.message : err);
});

process.on('unhandledRejection', (reason) => {
  console.error('[server] Unhandled Rejection:', reason);
});

const PORT = Number(process.env.PORT) || 3008;
const PUBLIC_DIR = __dirname;
const WP_UPLOADS_DIR = path.join(__dirname, 'wordpress');
const NOTIFIED_ORDERS_FILE = path.join(__dirname, 'notified_orders.json');

function dispatchBookSaleEmail(record) {
  try {
    const status = String(record.payment_status || '').toUpperCase().trim();
    const isCompletedSale = status.includes('COMPLETE') || Boolean(record.sendSaleEmail);
    if (!isCompletedSale) return;

    const orderId = record.m_payment_id || record.orderNumber || ('FLP-' + Date.now());
    let notified = [];
    if (fs.existsSync(NOTIFIED_ORDERS_FILE)) {
      try {
        notified = JSON.parse(fs.readFileSync(NOTIFIED_ORDERS_FILE, 'utf8'));
        if (!Array.isArray(notified)) notified = [];
      } catch (_) {
        notified = [];
      }
    }
    if (notified.includes(orderId)) return;
    notified.push(orderId);
    fs.writeFileSync(NOTIFIED_ORDERS_FILE, JSON.stringify(notified, null, 2), 'utf8');

    const amount = record.amount_gross || record.amount || record.total || '0.00';
    const custName = (record.customer && record.customer.name) ||
      [record.name_first, record.name_last].filter(Boolean).join(' ') || 'Customer';
    const custEmail = (record.customer && record.customer.email) || record.email_address || 'N/A';
    const custPhone = (record.customer && record.customer.phone) || record.cell_number || 'N/A';
    const custAddress = (record.customer && record.customer.address) || record.custom_str1 || 'N/A';
    const custNotes = (record.customer && record.customer.notes) || record.custom_str2 || '';
    const booksOrdered = Array.isArray(record.items) && record.items.length
      ? record.items.map(i => `${i.title} (x${i.qty}) - R ${(Number(i.price || 0) * Number(i.qty || 1)).toFixed(2)}`).join(', ')
      : (record.item_description || record.item_name || 'For Little People Storybook');

    const emailPayload = JSON.stringify({
      _subject: `New Book Sale Order #${orderId} - For Little People (R ${amount})`,
      _cc: 'tsoanelomodise@gmail.com,tricia.modise@gmail.com',
      _template: 'table',
      _captcha: 'false',
      Order_Number: orderId,
      Payment_Status: 'PAID (LIVE PAYFAST)',
      Total_Amount: `R ${amount} (VAT Incl.)`,
      Books_Ordered: booksOrdered,
      Customer_Name: custName,
      Customer_Email: custEmail,
      Customer_Phone: custPhone,
      Delivery_Address: custAddress,
      Delivery_Notes: custNotes || 'None',
      Order_Date: new Date().toISOString()
    });

    const req = https.request('https://formsubmit.co/ajax/admin@forlittlepeople.co.za', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Content-Length': Buffer.byteLength(emailPayload),
        'Origin': 'https://forlittlepeople.co.za',
        'Referer': 'https://forlittlepeople.co.za/'
      },
      timeout: 10000
    }, (res) => {
      res.resume();
      console.log(`[Book Sale Email] Dispatched to admin@forlittlepeople.co.za (CC: tsoanelomodise@gmail.com, tricia.modise@gmail.com) for Order #${orderId} [HTTP ${res.statusCode}]`);
    });
    req.on('error', (e) => console.error('[Book Sale Email] Error:', e.message));
    req.write(emailPayload);
    req.end();
  } catch (err) {
    console.error('[Book Sale Email] Dispatch exception:', err.message);
  }
}

const MIME_TYPES = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'application/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.gif': 'image/gif',
  '.svg': 'image/svg+xml',
  '.ico': 'image/x-icon',
  '.webp': 'image/webp',
  '.mp4': 'video/mp4',
  '.webm': 'video/webm',
  '.woff2': 'font/woff2',
  '.woff': 'font/woff',
  '.ttf': 'font/ttf',
  '.docx': 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  '.txt': 'text/plain; charset=utf-8'
};

const STATIC_ASSET_EXTS = new Set([
  '.png', '.jpg', '.jpeg', '.gif', '.svg', '.ico', '.webp',
  '.mp4', '.webm', '.css', '.js', '.json', '.woff', '.woff2', '.ttf'
]);

const COMPRESSIBLE_TYPES = [
  'text/html',
  'text/css',
  'application/javascript',
  'application/json',
  'image/svg+xml',
  'text/plain'
];

function resolveFilePath(baseDir, reqPath) {
  const assetsIdx = reqPath.indexOf('/assets/');
  if (assetsIdx > 0) {
    reqPath = reqPath.slice(assetsIdx);
  }

  if (reqPath === '/' || reqPath === '') {
    reqPath = '/index.html';
  }

  const safePath = path.normalize(reqPath).replace(/^(\.\.[\/\\])+/, '');
  const candidate = path.join(baseDir, safePath);

  try {
    if (fs.existsSync(candidate) && fs.statSync(candidate).isFile()) {
      return candidate;
    }
  } catch (_) {}

  if (baseDir === PUBLIC_DIR && reqPath.startsWith('/wp-content/uploads/')) {
    const wpCandidate = path.join(WP_UPLOADS_DIR, safePath);
    try {
      if (fs.existsSync(wpCandidate) && fs.statSync(wpCandidate).isFile()) {
        return wpCandidate;
      }
    } catch (_) {}
    const baseName = path.basename(reqPath);
    const strippedBase = baseName.replace(/-\d+x\d+(?=\.[a-zA-Z]+$)/, '');
    for (const name of [baseName, strippedBase]) {
      const assetMatch = path.join(baseDir, 'flp-assets', name);
      if (fs.existsSync(assetMatch) && fs.statSync(assetMatch).isFile()) {
        return assetMatch;
      }
      const newsMatch = path.join(baseDir, 'flp-assets', 'news', name);
      if (fs.existsSync(newsMatch) && fs.statSync(newsMatch).isFile()) {
        return newsMatch;
      }
    }
  }

  const ext = path.extname(reqPath).toLowerCase();
  if (STATIC_ASSET_EXTS.has(ext)) {
    const baseName = path.basename(reqPath);
    const strippedBase = baseName.replace(/-\d+x\d+(?=\.[a-zA-Z]+$)/, '');
    for (const name of [baseName, strippedBase]) {
      const assetMatch = path.join(baseDir, 'flp-assets', name);
      try {
        if (fs.existsSync(assetMatch) && fs.statSync(assetMatch).isFile()) {
          return assetMatch;
        }
      } catch (_) {}
      const newsMatch = path.join(baseDir, 'flp-assets', 'news', name);
      try {
        if (fs.existsSync(newsMatch) && fs.statSync(newsMatch).isFile()) {
          return newsMatch;
        }
      } catch (_) {}
    }
    return null;
  }

  const indexFallback = path.join(baseDir, 'index.html');
  try {
    if (fs.existsSync(indexFallback) && fs.statSync(indexFallback).isFile()) {
      return indexFallback;
    }
  } catch (_) {}
  return null;
}

function createDirectoryHandler(baseDir) {
  return function handleRequest(req, res) {
    res.on('error', (err) => {
      console.error('[server] Response socket error:', err.message);
    });

    try {
      if (req.method === 'POST' && req.url.startsWith('/api/payfast-preflight')) {
        let body = '';
        req.on('data', chunk => { body += chunk; });
        req.on('end', async () => {
          try {
            const payload = JSON.parse(body || '{}');
            const fields = payload.fields || {};
            const preferredSandbox = Boolean(payload.sandbox);

            const testEndpoint = (targetUrl, formFields) => new Promise((resolve) => {
              const encoded = Object.entries(formFields)
                .filter(([, v]) => v !== undefined && v !== null)
                .map(([k, v]) => `${encodeURIComponent(k)}=${encodeURIComponent(String(v))}`)
                .join('&');

              const pfReq = https.request(targetUrl, {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/x-www-form-urlencoded',
                  'Content-Length': Buffer.byteLength(encoded),
                  'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
                },
                timeout: 12000
              }, (pfRes) => {
                if (pfRes.statusCode === 302 || pfRes.statusCode === 301 || Boolean(pfRes.headers.location)) {
                  pfRes.resume();
                  resolve({
                    ok: true,
                    status: pfRes.statusCode,
                    location: pfRes.headers.location || null,
                    errors: []
                  });
                  return;
                }
                let html = '';
                pfRes.on('data', c => { html += c; });
                pfRes.on('end', () => {
                  const errSpans = [...html.matchAll(/<span class=["']err-msg["']>([\s\S]*?)<\/span>/gi)].map(m => m[1].trim());
                  const blockMsgs = [...html.matchAll(/<div class=["']error-block__message["']>([\s\S]*?)<\/div>/gi)]
                    .map(m => m[1].replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim());
                  const allErrors = [...errSpans, ...blockMsgs].filter(Boolean);
                  resolve({
                    ok: false,
                    status: pfRes.statusCode,
                    location: null,
                    errors: allErrors
                  });
                });
              });
              pfReq.on('error', (e) => resolve({ ok: false, status: 0, errors: [e.message] }));
              pfReq.on('timeout', () => { pfReq.destroy(); resolve({ ok: false, status: 0, errors: ['Timeout'] }); });
              pfReq.write(encoded);
              pfReq.end();
            });

            const liveUrl = 'https://www.payfast.co.za/eng/process';
            const sandboxUrl = 'https://sandbox.payfast.co.za/eng/process';
            const isDefaultSandboxId = String(fields.merchant_id || '').trim() === '10000100';

            // Try primary endpoint based on whether merchant_id is custom or default sandbox
            const primaryUrl = isDefaultSandboxId ? sandboxUrl : (preferredSandbox ? sandboxUrl : liveUrl);
            const secondaryUrl = primaryUrl === liveUrl ? sandboxUrl : liveUrl;

            let attempt = await testEndpoint(primaryUrl, fields);
            if (attempt.ok) {
              res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
              res.end(JSON.stringify({
                ok: true,
                actionUrl: primaryUrl,
                mode: primaryUrl === liveUrl ? 'LIVE' : 'SANDBOX',
                omitSignature: false
              }));
              return;
            }

            // Automatically try the alternate endpoint (e.g. user entered Live Merchant ID while Sandbox toggle was checked!)
            let altAttempt = await testEndpoint(secondaryUrl, fields);
            if (altAttempt.ok) {
              res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
              res.end(JSON.stringify({
                ok: true,
                actionUrl: secondaryUrl,
                mode: secondaryUrl === liveUrl ? 'LIVE' : 'SANDBOX',
                omitSignature: false
              }));
              return;
            }

            // If signature was present and caused a mismatch, try without signature on both endpoints
            if (fields.signature) {
              const fieldsNoSig = { ...fields };
              delete fieldsNoSig.signature;

              const noSigPrimary = await testEndpoint(primaryUrl, fieldsNoSig);
              if (noSigPrimary.ok) {
                res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
                res.end(JSON.stringify({
                  ok: true,
                  actionUrl: primaryUrl,
                  mode: primaryUrl === liveUrl ? 'LIVE' : 'SANDBOX',
                  omitSignature: true
                }));
                return;
              }

              const noSigSecondary = await testEndpoint(secondaryUrl, fieldsNoSig);
              if (noSigSecondary.ok) {
                res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
                res.end(JSON.stringify({
                  ok: true,
                  actionUrl: secondaryUrl,
                  mode: secondaryUrl === liveUrl ? 'LIVE' : 'SANDBOX',
                  omitSignature: true
                }));
                return;
              }
            }

            const liveErrors = primaryUrl === liveUrl ? attempt.errors : altAttempt.errors;
            const sandboxErrors = primaryUrl === sandboxUrl ? attempt.errors : altAttempt.errors;

            res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
            res.end(JSON.stringify({
              ok: false,
              liveErrors,
              sandboxErrors,
              errorSummary: (liveErrors.length ? `Live PayFast: ${liveErrors.join('; ')}` : '') +
                (sandboxErrors.length ? `${liveErrors.length ? ' | ' : ''}Sandbox PayFast: ${sandboxErrors.join('; ')}` : '')
            }));
          } catch (err) {
            res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
            res.end(JSON.stringify({ ok: false, errorSummary: err.message }));
          }
        });
        return;
      }

      if (req.method === 'POST' && req.url.startsWith('/api/payfast-notify')) {
        let body = '';
        req.on('data', chunk => { body += chunk; });
        req.on('end', () => {
          console.log('[PayFast ITN Received]:', body);
          try {
            const ordersFile = path.join(PUBLIC_DIR, 'orders.json');
            const existing = fs.existsSync(ordersFile) ? JSON.parse(fs.readFileSync(ordersFile, 'utf8')) : [];
            let parsed = {};
            try {
              parsed = JSON.parse(body);
            } catch (_) {
              parsed = Object.fromEntries(new URLSearchParams(body));
            }
            const record = {
              receivedAt: new Date().toISOString(),
              ...parsed
            };
            existing.unshift(record);
            fs.writeFileSync(ordersFile, JSON.stringify(existing, null, 2), 'utf8');
            dispatchBookSaleEmail(record);
          } catch (e) {
            console.error('[server] Error saving order record:', e.message);
          }
          res.writeHead(200, { 'Content-Type': 'text/plain', 'Access-Control-Allow-Origin': '*' });
          res.end('OK');
        });
        return;
      }

      if (req.method === 'GET' && req.url.startsWith('/api/orders')) {
        const ordersFile = path.join(PUBLIC_DIR, 'orders.json');
        const existing = fs.existsSync(ordersFile) ? fs.readFileSync(ordersFile, 'utf8') : '[]';
        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(existing);
        return;
      }

      const parsedUrl = new URL(req.url, `http://${req.headers.host || 'localhost'}`);
      const reqPath = decodeURIComponent(parsedUrl.pathname);
      const filePath = resolveFilePath(baseDir, reqPath);

      if (!filePath) {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('404 Not Found');
        return;
      }

      fs.stat(filePath, (statErr, finalStats) => {
        if (statErr || !finalStats.isFile()) {
          if (!res.headersSent) {
            res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
            res.end('404 Not Found');
          }
          return;
        }

        const ext = path.extname(filePath).toLowerCase();
        const contentType = MIME_TYPES[ext] || 'application/octet-stream';
        const etag = `W/"${finalStats.size.toString(16)}-${finalStats.mtimeMs.toString(16)}"`;

        const isCodeOrMarkup = ext === '.html' || ext === '.js' || ext === '.css';
        const cacheControl = isCodeOrMarkup
          ? 'no-store, no-cache, must-revalidate, max-age=0'
          : 'public, max-age=604800, stale-while-revalidate=86400';

        if (!isCodeOrMarkup && req.headers['if-none-match'] === etag) {
          res.writeHead(304, {
            'ETag': etag,
            'Cache-Control': cacheControl
          });
          res.end();
          return;
        }

        if (req.method === 'HEAD') {
          res.writeHead(200, {
            'Content-Length': finalStats.size,
            'Accept-Ranges': 'bytes',
            'Content-Type': contentType,
            'Cache-Control': cacheControl,
            'ETag': etag,
            'Access-Control-Allow-Origin': '*'
          });
          res.end();
          return;
        }

        if (ext === '.mp4' || ext === '.webm') {
          const range = req.headers.range;
          const fileSize = finalStats.size;

          if (range) {
            const parts = range.replace(/bytes=/, '').split('-');
            const start = parseInt(parts[0], 10);
            const end = parts[1] ? parseInt(parts[1], 10) : fileSize - 1;

            if (start >= fileSize || end >= fileSize) {
              res.writeHead(416, {
                'Content-Range': `bytes */${fileSize}`,
                'Content-Type': contentType
              });
              res.end();
              return;
            }

            const chunksize = (end - start) + 1;
            const file = fs.createReadStream(filePath, { start, end });
            file.on('error', (e) => console.error('[server] Video chunk error:', e.message));
            res.on('close', () => file.destroy());

            res.writeHead(206, {
              'Content-Range': `bytes ${start}-${end}/${fileSize}`,
              'Accept-Ranges': 'bytes',
              'Content-Length': chunksize,
              'Content-Type': contentType,
              'Cache-Control': cacheControl,
              'ETag': etag,
              'Access-Control-Allow-Origin': '*'
            });

            file.pipe(res);
            return;
          } else {
            res.writeHead(200, {
              'Content-Length': fileSize,
              'Accept-Ranges': 'bytes',
              'Content-Type': contentType,
              'Cache-Control': cacheControl,
              'ETag': etag,
              'Access-Control-Allow-Origin': '*'
            });

            const file = fs.createReadStream(filePath);
            file.on('error', (e) => console.error('[server] Video stream error:', e.message));
            res.on('close', () => file.destroy());
            file.pipe(res);
            return;
          }
        }

        const acceptEncoding = req.headers['accept-encoding'] || '';
        const isCompressible = COMPRESSIBLE_TYPES.some(type => contentType.includes(type));

        if (isCompressible && acceptEncoding.includes('gzip')) {
          res.writeHead(200, {
            'Content-Type': contentType,
            'Content-Encoding': 'gzip',
            'Vary': 'Accept-Encoding',
            'Cache-Control': cacheControl,
            'ETag': etag,
            'Access-Control-Allow-Origin': '*'
          });

          const raw = fs.createReadStream(filePath);
          const gz = zlib.createGzip();
          raw.on('error', (e) => console.error('[server] Gzip read error:', e.message));
          gz.on('error', (e) => console.error('[server] Gzip compress error:', e.message));
          res.on('close', () => {
            raw.destroy();
            gz.destroy();
          });
          raw.pipe(gz).pipe(res);
          return;
        } else if (isCompressible && acceptEncoding.includes('deflate')) {
          res.writeHead(200, {
            'Content-Type': contentType,
            'Content-Encoding': 'deflate',
            'Vary': 'Accept-Encoding',
            'Cache-Control': cacheControl,
            'ETag': etag,
            'Access-Control-Allow-Origin': '*'
          });

          const raw = fs.createReadStream(filePath);
          const df = zlib.createDeflate();
          raw.on('error', (e) => console.error('[server] Deflate read error:', e.message));
          df.on('error', (e) => console.error('[server] Deflate compress error:', e.message));
          res.on('close', () => {
            raw.destroy();
            df.destroy();
          });
          raw.pipe(df).pipe(res);
          return;
        }

        res.writeHead(200, {
          'Content-Length': finalStats.size,
          'Content-Type': contentType,
          'Cache-Control': cacheControl,
          'ETag': etag,
          'Access-Control-Allow-Origin': '*'
        });

        const raw = fs.createReadStream(filePath);
        raw.on('error', (e) => console.error('[server] Stream error:', e.message));
        res.on('close', () => raw.destroy());
        raw.pipe(res);
      });
    } catch (err) {
      if (!res.headersSent) {
        res.writeHead(500, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('500 Server Error');
      }
    }
  };
}

// Standalone For Little People Server
const flpHandler = createDirectoryHandler(PUBLIC_DIR);
const srv = http.createServer(flpHandler);
srv.on('error', (err) => {
  console.error(`[server] Port ${PORT} notice:`, err.message);
});
srv.listen(PORT, () => {
  console.log(`For Little People standalone server running at http://localhost:${PORT}`);
});

