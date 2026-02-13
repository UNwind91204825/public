//ここに追加したいJavaScript、jQueryを記入してください。
//このJavaScriptファイルは、親テーマのJavaScriptファイルのあとに呼び出されます。
//JavaScriptやjQueryで親テーマのjavascript.jsに加えて関数を記入したい時に使用します。
document.addEventListener("DOMContentLoaded", function(){

  document.getElementById("confirm-btn").addEventListener("click", function(){

    document.getElementById("confirm-name").textContent =
      document.getElementById("your-name").value;


    document.getElementById("confirm-email").textContent =
      document.getElementById("your-email").value;


    document.getElementById("confirm-subject").textContent =
      document.getElementById("your-subject").value;


    document.getElementById("confirm-message").textContent =
      document.getElementById("your-message").value;

    document.getElementById("form-area").style.display = "none";
    document.getElementById("confirm-area").style.display = "block";
  });

  document.getElementById("back-btn").addEventListener("click", function(){
    document.getElementById("form-area").style.display = "block";
    document.getElementById("confirm-area").style.display = "none";
  });

});

document.addEventListener("DOMContentLoaded", function() {

    const nameField = document.getElementById("your-name");
    const emailField = document.getElementById("your-email");
    const subjectField = document.getElementById("your-subject");
    const messageField = document.getElementById("your-message");
    const confirmBtn = document.getElementById("confirm-btn");

  function checkRequired() {
    if (nameField.value.trim() !== "" && emailField.value.trim() !== "" &&
        subjectField.value.trim() !== "" && messageField.value.trim() !== "") {
      confirmBtn.disabled = false;
      confirmBtn.style.opacity = "1";
    } else {
      confirmBtn.disabled = true;
      confirmBtn.style.opacity = "0.5";
    }
  }

  nameField.addEventListener("input", checkRequired);
  emailField.addEventListener("input", checkRequired);
  subjectField.addEventListener("input", checkRequired);
  messageField.addEventListener("input", checkRequired);

});
