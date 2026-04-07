<!DOCTYPE html>
<html>
<head>
    <title>PricelistE Import Tool</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .progress { width: 100%; height: 30px; background: #f0f0f0; border-radius: 5px; overflow: hidden; margin: 10px 0; }
        .bar { height: 100%; background: #4CAF50; width: 0%; transition: width 0.3s; }
        .status { margin: 10px 0; padding: 10px; background: #f9f9f9; border-left: 4px solid #2196F3; }
        .error { border-left-color: #f44336; }
        .success { border-left-color: #4CAF50; }
        button { padding: 10px 20px; background: #2196F3; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1976D2; }
        textarea { width: 100%; height: 300px; }
    </style>
</head>
<body>
    <h1>📋 PricelistE Import</h1>
    <p>Paste the PricelistE.txt content below and click Import:</p>
    
    <textarea id="pricelist" placeholder="Paste PricelistE content here..."></textarea>
    <br><br>
    
    <button onclick="importPricelist()">🚀 Import PricelistE</button>
    <button onclick="clearForm()" style="background: #f44336;">Clear</button>
    
    <div id="output" style="margin-top: 20px;"></div>

    <script>
        async function importPricelist() {
            const content = document.getElementById('pricelist').value;
            const output = document.getElementById('output');
            
            if (!content.trim()) {
                output.innerHTML = '<div class="status error">❌ Please paste the PricelistE content first</div>';
                return;
            }

            output.innerHTML = '<div class="status">⏳ Importing...</div>';
            
            try {
                const response = await fetch('/api/import-pricelist', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ content })
                });

                const data = await response.json();
                
                if (data.success) {
                    output.innerHTML = `
                        <div class="status success">
                            ✅ <strong>Import Successful!</strong><br>
                            Updated: ${data.updated} products<br>
                            Created: ${data.created} products<br>
                            Errors: ${data.errors}
                        </div>
                    `;
                } else {
                    output.innerHTML = `<div class="status error">❌ Error: ${data.message}</div>`;
                }
            } catch (error) {
                output.innerHTML = `<div class="status error">❌ Error: ${error.message}</div>`;
            }
        }

        function clearForm() {
            document.getElementById('pricelist').value = '';
            document.getElementById('output').innerHTML = '';
        }
    </script>
</body>
</html>
