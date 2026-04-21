import ftplib

FTP_HOST = 'domplacampo.com'
FTP_USER = 'ftp_insumos@domplacampo.com'
FTP_PASS = 'j0z^,R;}Z8ej'

def list_recursive(ftp, depth=0):
    try:
        items = ftp.nlst()
        for item in items:
            print("  " * depth + item)
            try:
                ftp.cwd(item)
                list_recursive(ftp, depth + 1)
                ftp.cwd('..')
            except:
                pass
    except Exception as e:
        print(f"Error listing: {e}")

try:
    print(f"Connecting to {FTP_HOST}...")
    ftp = ftplib.FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)
    print("Login successful.")
    print("Current directory:", ftp.pwd())
    print("Contents:")
    list_recursive(ftp)
    ftp.quit()
except Exception as e:
    print(f"Error: {e}")
