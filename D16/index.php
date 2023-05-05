<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D16</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>API Request Logger</h1>
    <button type="submit">Request</button>

    <script>
        const button = document.querySelector("button[type=submit]");
        button.addEventListener("click", async () => {
            const body = {
                name: "andi"
            }

            const api = await fetch("save_log.php", {
                method: "POST",
                body: JSON.stringify(body),
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
            });
            const result = await api.json();
            console.log(result)
        })
    </script>
</body>

</html>