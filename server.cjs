
const http = require('node:http');
const fs = require('node:fs');
const path = require('node:path');
const root = path.join(__dirname, 'src');
const types = { '.html': 'text/html; charset=utf-8', '.js': 'text/javascript; charset=utf-8', '.css': 'text/css; charset=utf-8' };
const server = http.createServer((req, res) => {
  const routes = { '/': 'index.html', '/index.html': 'index.html', '/vibe.html': 'vibe.html', '/vibe.js': 'vibe.js', '/landing.js': 'landing.js', '/output.css': 'output.css' };
  const name = routes[new URL(req.url, 'http://localhost').pathname];
  if (!name) { res.writeHead(404); return res.end('Not found'); }
  fs.readFile(path.join(root, name), (error, data) => {
    if (error) { res.writeHead(404); return res.end('File belum tersedia'); }
    res.writeHead(200, { 'Content-Type': types[path.extname(name)] });
    res.end(data);
  });
});
server.on('error', (error) => {
  if (error.code === 'EADDRINUSE') {
    console.log('Port 5173 sedang digunakan. Jika ini server FlipPlay yang sudah aktif, buka http://127.0.0.1:5173/vibe.html');
    console.log('Untuk menjalankan ulang dari terminal ini, hentikan server lama terlebih dahulu.');
    return;
  }
  console.error(error.message);
  process.exitCode = 1;
});
server.listen(5173, '127.0.0.1', () => console.log('FlipPlay: http://127.0.0.1:5173'));
