<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Account Deletion Support | Bible ΑΩ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            /* background: #fff; */
            border-radius: 12px;
            /* box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); */
            padding: 2rem;
            max-width: 600px;
            text-align: center;
        }

        .card img {
            max-width: 150px;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        p {
            margin: 0.5rem 0;
            line-height: 1.5;
        }

        .email-link {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .email-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <a href="/"><img src="https://bible.elcadia.com/uploads/settings/175007442168500435d4a50.app_logo.png"
                    alt="Bible ΑΩ"></a>
            <h1>Account Deletion Support</h1>
            <p><strong>Last Updated:</strong> <span id="lastUpdated"></span></p>

            <h2>Contact</h2>
            <p>Email us at:
                <a href="mailto:alfaomegabible@gmail.com" class="email-link">alfaomegabible@gmail.com</a>
            </p>

            <p>If you wish to delete your account, please contact our support team using the email above.
                We will assist you with the account deletion process. If you have any questions or need further
                assistance, don’t hesitate to reach out.
            </p>
        </div>
    </div>
    <script>
        // Get today's date
        const today = new Date();

        // Options for formatting: "Month Day, Year"
        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };

        // Format the date
        const formattedDate = today.toLocaleDateString('en-US', options);

        // Set the date inside the span
        document.getElementById('lastUpdated').textContent = formattedDate;
    </script>
</body>

</html>
