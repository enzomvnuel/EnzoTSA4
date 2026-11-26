"""Run after tests and `composer install --no-dev` to build the host upload ZIP."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED
import secrets
root = Path(__file__).resolve().parents[1]
if not (root / 'vendor/autoload.php').is_file():
 raise SystemExit('Missing Composer dependencies: build using the GitHub workflow first.')
out = root / 'build'
out.mkdir(exist_ok=True)
(root / 'storage/app/installer.key').write_text(secrets.token_hex(24) + '\n')
excluded_dirs = {'.git', '.github', 'node_modules', 'build', 'tests'}
excluded_files = {'.env', '.env.setup', '.phpunit.result.cache', 'installed.lock', 'database.sqlite', 'phpunit.xml', '.DS_Store'}
with ZipFile(out / 'EnzoTSA4-InfinityFree.zip', 'w', ZIP_DEFLATED) as archive:
 for path in sorted(root.rglob('*')):
  if not path.is_file(): continue
  rel = path.relative_to(root)
  if any(part in excluded_dirs for part in rel.parts): continue
  if path.name in excluded_files: continue
  if rel.parts[:2] == ('bootstrap', 'cache') and path.suffix == '.php': continue
  if rel.parts[:2] == ('storage', 'framework') and path.name != '.gitkeep': continue
  if rel.parts[:2] == ('storage', 'logs') and path.name != '.gitkeep': continue
  if rel.parts[:2] == ('public', 'uploads') and path.name not in {'.htaccess','.gitkeep'}: continue
  archive.write(path, rel.as_posix())
print('Built build/EnzoTSA4-InfinityFree.zip; installer key included privately.')
