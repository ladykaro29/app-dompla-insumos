"""
deploy_fix500.py — Sube solo los archivos que causan el 500 y los que han cambiado recientemente.
"""
import ftplib
import os

FTP_HOST = 'domplacampo.com'
FTP_USER = 'ftp_insumos@domplacampo.com'
FTP_PASS = 'j0z^,R;}Z8ej'

# Lista exacta de archivos a subir: (ruta_local, ruta_remota)
FILES = [
    # ── CRÍTICO: helpers que faltan en el servidor ──────────────────────
    ('app/helpers/WhatsApp.php',            'app/helpers/WhatsApp.php'),
    ('app/helpers/AI.php',                  'app/helpers/AI.php'),

    # ── Router principal (ahora con file_exists guards) ─────────────────
    ('public/index.php',                    'public/index.php'),

    # ── Vista catálogo de inventario (referenciada pero inexistente) ─────
    ('app/views/inventario/catalogo.php',   'app/views/inventario/catalogo.php'),

    # ── Vistas mejoradas con nuevo diseño ───────────────────────────────
    ('app/views/login/index.php',           'app/views/login/index.php'),
    ('app/views/inventario/index.php',      'app/views/inventario/index.php'),
    ('app/views/inventario/categorias.php', 'app/views/inventario/categorias.php'),
    ('app/views/inventario/proveedores.php','app/views/inventario/proveedores.php'),
    ('app/views/layout/sidebar.php',        'app/views/layout/sidebar.php'),
    ('app/views/dashboard/index.php',       'app/views/dashboard/index.php'),
]

def ensure_remote_dir(ftp, remote_path):
    """Crea los directorios remotos necesarios si no existen."""
    parts = remote_path.split('/')
    path = ''
    for part in parts:
        if not part:
            continue
        path = path + '/' + part if path else part
        try:
            ftp.mkd(path)
        except ftplib.error_perm:
            pass  # Ya existe

def upload_file(ftp, local_path, remote_path):
    ensure_remote_dir(ftp, os.path.dirname(remote_path))
    with open(local_path, 'rb') as f:
        ftp.storbinary(f'STOR {remote_path}', f)
    print(f'  OK  {remote_path}')

def main():
    print(f'Conectando a {FTP_HOST}...')
    ftp = ftplib.FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)
    print(f'Login OK. Directorio remoto: {ftp.pwd()}\n')

    errors = []
    for local, remote in FILES:
        if not os.path.exists(local):
            print(f'  ERR  ARCHIVO LOCAL NO ENCONTRADO: {local}')
            errors.append(local)
            continue
        try:
            upload_file(ftp, local, remote)
        except Exception as e:
            print(f'  ERR  Error subiendo {remote}: {e}')
            errors.append(remote)

    ftp.quit()

    print()
    if errors:
        print(f'Completado con {len(errors)} error(es): {errors}')
    else:
        print('Todos los archivos subidos correctamente. El 500 debería estar resuelto.')

if __name__ == '__main__':
    main()
