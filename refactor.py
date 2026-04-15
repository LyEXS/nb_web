import os, re
views_dir = 'resources/views'

replacements = {
    'class="container"': 'class="page-wrap"',
    'class="panel"': 'class="box"',
    'class="topbar"': 'class="box"',
    'class="grid"': 'class="services-grid"',
    'class="grid-2"': 'class="row2"',
    'class="grid grid-2"': 'class="row2"',
    'class="title"': 'class="form-title"',
    'class="muted"': 'class="form-sub"',
    'class="btn"': 'class="btn-primary"',
    'class="btn btn-outline"': 'class="btn-secondary"',
    '<button type="submit">': '<button type="submit" class="btn-primary">',
    'class="form-group"': 'class="field"',
    'class="form-control"': '',
    '<table': '<table style="width:100%; text-align:left; border-collapse:collapse;"'
}

for root, dirs, files in os.walk(views_dir):
    for file in files:
        if file.endswith('.blade.php'):
            path = os.path.join(root, file)
            with open(path, 'r') as f:
                content = f.read()
            for old, new in replacements.items():
                content = content.replace(old, new)
            # Find all <div class="mb-xx"> and replace with <div class="field">
            content = re.sub(r'<div class="mb-[0-9]+">', '<div class="field">', content)
            
            with open(path, 'w') as f:
                f.write(content)

print("Done refactoring!")
