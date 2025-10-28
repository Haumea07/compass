<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Terms and Privacy</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* Paste your provided CSS here */
    :root {
      --yellow: #ffce00;
      --white: #FFFFFF;
      --dark: #333333;
      --blue: #00BFFF;
      --maroon: #800000;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background-color: var(--white);
      color: var(--dark);
    }

    .container {
      background: var(--white);
      width: 450px;
      padding: 1.5rem;
      margin: 50px auto;
      border-radius: 10px;
      box-shadow: 0 20px 35px rgba(0, 0, 0, 0.2);
    }

    .form-title {
      font-size: 1.5rem;
      font-weight: bold;
      text-align: center;
      padding: 1.3rem;
      margin-bottom: 0.4rem;
      color: var(--blue);
    }

    .policy-section {
      margin: 1.5rem 0;
    }

    .policy-section h2 {
      font-size: 1.2rem;
      color: var(--maroon);
      margin-bottom: 0.5rem;
    }

    .policy-section p {
      font-size: 0.95rem;
      line-height: 1.5rem;
      text-align: justify;
    }

    .back-button {
      display: block;
      margin: 1.5rem auto 0;
      font-size: 1rem;
      background-color: var(--blue);
      color: var(--white);
      border: none;
      padding: 0.6rem 1.2rem;
      border-radius: 5px;
      cursor: pointer;
    }

    .back-button:hover {
      background-color: var(--maroon);
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="form-title">Terms of Service & Privacy Policy</div>

    <div class="policy-section">
      <h2>Terms of Service</h2>
      <p>
        By accessing or using our website, you agree to comply with and be bound by the following terms:
        You must use the site lawfully, maintain account confidentiality, and respect our intellectual property.
        We reserve the right to suspend access for violations. These terms may change, and continued use implies
        acceptance.
      </p>
    </div>

    <div class="policy-section">
      <h2>Privacy Policy</h2>
      <p>
        We value your privacy. We collect minimal personal data to improve our services. Your information is never sold
        and is protected by industry-standard security practices.
        You have the right to access, update, or request deletion of your data at any time.
      </p>
    </div>

    <button class="back-button" onclick="history.back()">Go Back</button>
  </div>

</body>

</html>