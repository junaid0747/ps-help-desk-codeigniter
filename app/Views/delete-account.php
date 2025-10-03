<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?= base_url('front_assets/images/favicon.png');?>" type="image/x-icon">  
    <title>Delete Account Request | Parts Specialists App</title>
    <style type="text/css">
      html,
      body {
        height: 100%;
        margin: 0;
        padding: 0;
      }
      .mainDiv {
        display: flex;
        height: 100vh; /* Full viewport height */
        width: 100vw; /* Full viewport width */
        align-items: center;
        justify-content: center;
        background-color: #f9f9f9;
        font-family: "Open Sans", sans-serif;
      }
      .cardStyle {
        width: 500px;
        border-color: white;
        background: #fff;
        padding: 36px 0;
        border-radius: 4px;
        margin: 30px 0;
        box-shadow: 0px 0 2px 0 rgba(0, 0, 0, 0.25);
      }
      #partsSpecialistsLogo {
        margin: auto;
        display: flex;
        flex-direction: column;
        width: 86%;
        max-width: 100%;
        height: auto;
      }
      .formTitle {
        font-weight: 600;
        margin-top: 20px;
        color: #2f2d3b;
        text-align: center;
      }
      .inputLabel {
        font-size: 12px;
        color: #555;
        margin-bottom: 6px;
        margin-top: 24px;
      }
      .inputDiv {
        width: 70%;
        display: flex;
        flex-direction: column;
        margin: auto;
      }
      input {
        height: 40px;
        font-size: 16px;
        border-radius: 4px;
        border: none;
        border: solid 1px #ccc;
        padding: 0 11px;
      }
      input:disabled {
        cursor: not-allowed;
        border: solid 1px #eee;
      }
      .buttonWrapper {
        margin-top: 40px;
      }
      .submitButton {
        width: 70%;
        height: 40px;
        margin: auto;
        display: block;
        color: #fff;
        background-color: #42A829;
        border-color: #42A829;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.12);
        box-shadow: 0 2px 0 rgba(0, 0, 0, 0.035);
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
      }
      .submitButton:disabled,
      button[disabled] {
        border: 1px solid #cccccc;
        background-color: #cccccc;
        color: #666666;
      }

      #loader {
        position: absolute;
        z-index: 1;
        margin: -2px 0 0 10px;
        border: 4px solid #f3f3f3;
        border-radius: 50%;
        border-top: 4px solid #666666;
        width: 14px;
        height: 14px;
        -webkit-animation: spin 2s linear infinite;
        animation: spin 2s linear infinite;
      }

      @keyframes spin {
        0% {
          transform: rotate(0deg);
        }
        100% {
          transform: rotate(360deg);
        }
      }
    </style>
  </head>
  <body>
    <section class="main-section">
      <div class="mainDiv">
        <div class="cardStyle">
          <form
            action="javascript:void(0)"
            method="post"
            name="deleteAccountForm"
            id="deleteAccountForm"
          >
            <img src="<?= base_url('front_assets/images/logo.png');?>" id="partsSpecialistsLogo" />
            <h2 class="formTitle">Request account deletion here.</h2>

            <div class="inputDiv">
              <label class="inputLabel" for="email">Your Email</label>
              <input type="email" id="email" name="email" required />
            </div>
            <div class="inputDiv">
              <label class="inputLabel" for="password">Your Password</label>
              <input type="password" id="password" name="password" required />
            </div>

            <div class="buttonWrapper">
              <button
                type="submit"
                id="submitButton"
                onclick="validateRequestForm()"
                class="submitButton pure-button pure-button-primary"
              >
                <span>Delete Account</span>
                <span id="loader"></span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </section>

    <script type="text/javascript">
      const SERVER = "<?= getenv('app.baseURL') ?>";
      enableSubmitButton();

      function enableSubmitButton() {
        document.getElementById("submitButton").disabled = false;
        document.getElementById("loader").style.display = "none";
      }

      function disableSubmitButton() {
        document.getElementById("submitButton").disabled = true;
        document.getElementById("loader").style.display = "unset";
      }

      function validateRequestForm() {
        const form = document.getElementById("deleteAccountForm");
        let isValid = true;

        for (const element of form.elements) {
          if (element.value.trim() === "" && element.hasAttribute("required")) {
            console.log("Required field missing:", element.name);
            alert("Please fill out all required fields.");  // User feedback
            isValid = false;
            break;
          }
        }

        if (isValid) {
          onDeleteAccount();  // Proceed if form is valid
        }

        return false;  // Prevent form from submitting traditionally
      }

      async function onDeleteAccount() {
        disableSubmitButton();

        try {
          const email = document.getElementById("email").value;
          const password = document.getElementById("password").value;

          const response = await fetch(`${SERVER}/users/auth/ajax/delete_account`, {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
            },
            body: JSON.stringify({ email, password }),
          });

          const data = await response.json();

          if (response.ok) {
            alert(data.message);
            window.location.href = `${SERVER}`;
          } else {
            console.error("Fetch call failed:", data.message);
            alert(data.message);
            setTimeout(enableSubmitButton, 1000);
          }
        } catch (error) {
          console.error("Error during fetch:", error);
          alert("An error occurred while trying to delete the account. Please try again later.");
        } finally {
          enableSubmitButton();  // Ensure button is re-enabled
        }
      }
    </script>
  </body>
</html>
