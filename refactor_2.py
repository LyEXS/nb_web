import os, re
views_dir = 'resources/views'

for root, dirs, files in os.walk(views_dir):
    for file in files:
        if file.endswith('.blade.php'):
            path = os.path.join(root, file)
            with open(path, 'r') as f:
                content = f.read()
            
            # Form elements
            content = content.replace('class="cards"', 'class="services-grid"')
            content = content.replace('class="card"', 'class="svc-card"')
            content = content.replace('class="services-grid"', 'class="services-grid"') # safe
            
            # Button fixes
            content = content.replace('class="btn-primary btn-outline"', 'class="btn-secondary"')
            content = content.replace('class="btn btn-primary"', 'class="btn-primary"')
            
            # Fix duplicate classes / weird nesting occasionally
            content = content.replace('class="svc-card"', 'class="svc-card box"')
            
            with open(path, 'w') as f:
                f.write(content)

print("Pass 2 Refactoring done.")
