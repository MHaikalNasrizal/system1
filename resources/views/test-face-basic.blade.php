<!DOCTYPE html>
<html>
<head>
    <title>Azure Face API Basic Test</title>
</head>
<body>
    <h1>Azure Face API Basic Test</h1>
    
    <div id="result">Testing Azure Face API...</div>
    
    <script>
        // Test Azure Face API directly from browser
        async function testFaceAPI() {
            try {
                const imageUrl = 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Vd-Orig.png/256px-Vd-Orig.png';
                
                const response = await fetch('/system3/public/api/test-face-basic', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        image_url: imageUrl
                    })
                });
                
                const result = await response.json();
                document.getElementById('result').innerHTML = '<pre>' + JSON.stringify(result, null, 2) + '</pre>';
                
            } catch (error) {
                document.getElementById('result').innerHTML = 'Error: ' + error.message;
            }
        }
        
        // Run test on page load
        testFaceAPI();
    </script>
</body>
</html>