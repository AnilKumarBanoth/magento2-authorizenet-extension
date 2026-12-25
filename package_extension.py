import os
import zipfile

base_dir = os.path.dirname(os.path.abspath(__file__))
output_zip = os.path.join(base_dir, "anilkumar-authorizenet.zip")

if os.path.exists(output_zip):
    os.remove(output_zip)

with zipfile.ZipFile(output_zip, 'w', zipfile.ZIP_DEFLATED) as z:
    app_dir = os.path.join(base_dir, "app")
    for root, dirs, files in os.walk(app_dir):
        for f in files:
            full_path = os.path.join(root, f)
            rel_path = os.path.relpath(full_path, base_dir)
            z.write(full_path, rel_path.replace("\\", "/"))

print(f"Successfully packaged: {output_zip} ({os.path.getsize(output_zip)} bytes)")
