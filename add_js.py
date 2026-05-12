import glob

files = glob.glob('c:/xampp/htdocs/ssp-project/resources/views/pages/*.blade.php')

js_code = """
<script>
function addToFavorites(btn) {
    var card = btn.parentElement.parentElement;
    var img = card.querySelector('img').getAttribute('src');
    var name = card.querySelector('h3').innerText.trim();
    var priceElement = card.querySelector('h3').nextElementSibling;
    var price = priceElement ? priceElement.innerText.trim().replace(/[^0-9.]/g, '') : '0';
    
    // Create form to submit
    var form = document.createElement('form');
    form.method = 'GET';
    form.action = '{{ route("favorites.add") }}';
    
    var inputName = document.createElement('input');
    inputName.type = 'hidden';
    inputName.name = 'name';
    inputName.value = name;
    form.appendChild(inputName);
    
    var inputPrice = document.createElement('input');
    inputPrice.type = 'hidden';
    inputPrice.name = 'price';
    inputPrice.value = price;
    form.appendChild(inputPrice);
    
    var inputImage = document.createElement('input');
    inputImage.type = 'hidden';
    inputImage.name = 'image';
    inputImage.value = img;
    form.appendChild(inputImage);
    
    document.body.appendChild(form);
    form.submit();
}
</script>
"""

for file in files:
    if file.endswith('home.blade.php') or file.endswith('about.blade.php') or file.endswith('cart.blade.php') or file.endswith('checkout.blade.php') or file.endswith('categories.blade.php') or file.endswith('favorites.blade.php'):
        continue
    
    with open(file, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Check if already added
    if 'addToFavorites(btn)' not in content:
        # Add onclick to button
        # button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'"
        # We'll just replace `<button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;"`
        
        target = '<button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;"'
        replacement = target + ' onclick="addToFavorites(this)"'
        
        content = content.replace(target, replacement)
        
        # Add script before @endsection
        content = content.replace('@endsection', js_code + '\n@endsection')
        
        with open(file, 'w', encoding='utf-8') as f:
            f.write(content)

print('Done adding JS')
