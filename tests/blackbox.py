"""Uji black box. Jalankan di database contoh yang baru di-seed (mengubah data!).
   pip install requests && python tests/blackbox.py http://localhost:8080
"""
import html, re, sys, requests

BASE = (sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8080').rstrip('/')
gagal = []


def cek(nama, ok):
    print(('LULUS ' if ok else 'GAGAL ') + nama)
    if not ok:
        gagal.append(nama)


def token(s, path):
    html = s.get(BASE + path).text
    m = re.search(r'name="csrf_test_name" value="([^"]+)"', html)
    return m.group(1) if m else ''


def post(s, path, data, dari='/', **kw):
    data = dict(data, csrf_test_name=token(s, dari))
    return s.post(BASE + path, data=data, headers={'Referer': BASE + dari}, **kw)


def masuk(user, pw):
    s = requests.Session()
    post(s, '/login', {'username': user, 'password': pw}, '/login')
    return s


admin, staf = masuk('admin', 'Admin#12345'), masuk('staf', 'Staf#12345')
cek('login admin', 'Halo,' in admin.get(BASE + '/').text)

# 2. Akses tanpa login / setelah logout
for p in ['/', '/pesanan', '/pesanan/1', '/users', '/ekspor/pesanan', '/chat', '/riwayat']:
    cek('tanpa login ditolak ' + p, requests.get(BASE + p, allow_redirects=False).status_code in (302, 303, 401))
s = masuk('staf2', 'Staf#12345')
post(s, '/logout', {})
cek('setelah logout ditolak', s.get(BASE + '/pesanan', allow_redirects=False).status_code in (302, 303))

# 3. SQL injection
x = masuk("admin' OR '1'='1", "' OR '1'='1")
cek('SQL injection login gagal', 'Halo,' not in x.get(BASE + '/').text)
cek('SQL injection di filter', admin.get(BASE + "/riwayat?status=' OR 1=1--&dari=' --").status_code == 200)

# 4. XSS
jahat = '<script>alert(1)</script>'
post(admin, '/pelanggan', {'nama': jahat, 'no_wa': '080000000099', 'alamat': '=1+1'}, '/pelanggan/baru')
halaman = admin.get(BASE + '/pelanggan').text
cek('XSS di-escape', jahat not in halaman and '&lt;script&gt;' in halaman)
cek('header CSP ada', 'Content-Security-Policy' in admin.get(BASE + '/').headers)
cek('POST tanpa token CSRF ditolak', admin.post(BASE + '/pesanan/1/hapus', allow_redirects=False).status_code != 200
    and admin.get(BASE + '/pesanan/1').status_code == 200)

# 5. Validasi server
r = post(admin, '/pesanan', {'customer_id': 1, 'product_id[]': '1', 'qty[]': '-5'}, '/pesanan/baru')
cek('qty negatif ditolak', 'harus angka 1 sampai 999' in r.text)
r = post(admin, '/pesanan', {'customer_id': 1, 'product_id[]': '1', 'qty[]': '999'}, '/pesanan/baru')
cek('melebihi stok ditolak', 'tidak cukup' in r.text)
r = post(admin, '/produk', {'nama': 'x', 'harga': '-1', 'stok': '1'}, '/produk/baru')
cek('harga negatif ditolak', '/produk/baru' in r.url)
r = post(admin, '/produk', {'nama': 'Palsu', 'harga': '1000', 'stok': '1'}, '/produk/baru',
         files={'foto': ('a.jpg', b'<?php echo 1; ?>', 'image/jpeg')})
cek('unggah PHP berkedok JPG ditolak', 'Foto harus' in r.text)

# Total dihitung server
r = post(staf, '/pesanan', {'customer_id': 1, 'product_id[]': '5', 'qty[]': '3', 'total': '1'}, '/pesanan/baru')
cek('total otomatis 3 x 25.000', 'Rp75.000' in r.text)
cek('tombol Kirim ke WA', 'https://wa.me/6280000000001?text=' in html.unescape(r.text))

# 6. Manipulasi ID dan peran (pesanan 4 milik admin)
cek('staf tidak bisa lihat pesanan orang lain', staf.get(BASE + '/pesanan/4').status_code == 404)
cek('staf tidak bisa ubah status orang lain', post(staf, '/pesanan/4/status', {'status': 'batal'}).status_code == 404)
for p in ['/users', '/produk/1/ubah', '/ekspor/produk']:
    cek('staf ditolak ' + p, staf.get(BASE + p).status_code == 403)

# 7. Rahasia
for p in ['/.env', '/../.env', '/writable/logs/', '/app/Config/Database.php']:
    r = requests.get(BASE + p)
    cek('tidak bocor ' + p, r.status_code >= 400 or 'database.default' not in r.text)

# 8. Penyalahgunaan bot
t = re.search(r'name="csrf" content="([^"]+)"', staf.get(BASE + '/').text).group(1)
h = {'X-CSRF-TOKEN': t, 'X-Requested-With': 'XMLHttpRequest'}
kode = [staf.post(BASE + '/chat', data={'pesan': 'halo'}, headers=h).status_code for _ in range(6)]
cek('pesan ke-6 dalam semenit ditolak', kode[:5] == [200] * 5 and kode[5] == 429)
cek('pesan terlalu panjang ditolak', staf.post(BASE + '/chat', data={'pesan': 'a' * 501}, headers=h).status_code == 422)

# Fitur lain
cek('riwayat termahal', admin.get(BASE + '/riwayat?urut=termahal').status_code == 200)
csv = admin.get(BASE + '/ekspor/pesanan')
cek('ekspor CSV', csv.status_code == 200 and 'Kode;Tanggal' in csv.text)

# 1. Login gagal berulang (terakhir, karena mengunci akun staf2)
for _ in range(5):
    masuk('staf2', 'salah')
x = masuk('staf2', 'Staf#12345')
cek('terkunci setelah 5 kali gagal', 'Halo,' not in x.get(BASE + '/').text)
y = masuk('admin', 'Admin#12345')
cek('username lain juga terkunci', 'Halo,' not in y.get(BASE + '/').text)
cek('form login dinonaktifkan', '<fieldset disabled>' in y.get(BASE + '/login').text)

print('\n' + ('SEMUA LULUS' if not gagal else f'{len(gagal)} GAGAL: {gagal}'))
sys.exit(1 if gagal else 0)
