// Admin Dashboard Sidebar Dropdown
if (document.querySelector(".admin-dash-sidebar-dropdown-item")) {
  document
    .querySelector(".admin-dash-sidebar-dropdown-item")
    .addEventListener(() => {
      console.log("abs");
    });
}

/******************** Universal Functions *********************/
/* Custom Query Selectors */
HTMLElement.prototype.findParent = function (query) {
  var currentElement = this.parentNode;
  while (currentElement) {
    if (currentElement.matches(query)) {
      return currentElement;
    }
    currentElement = currentElement.parentNode;
  }
  return false;
};
Object.defineProperty(HTMLElement.prototype, "select", {
  value: HTMLElement.prototype.querySelector,
  writable: true,
  enumerable: false,
  configurable: true,
});
Object.defineProperty(HTMLElement.prototype, "selectAll", {
  value: HTMLElement.prototype.querySelectorAll,
  writable: true,
  enumerable: false,
  configurable: true,
});

/* Utility Functions */
function getBase64(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = () => resolve(reader.result);
    reader.onerror = (error) => reject(error);
  });
}
function isNumberKey(evt) {
  var charCode = evt.which ? evt.which : evt.keyCode;
  if (charCode > 31 && (charCode < 48 || charCode > 57)) return false;
  return true;
}
/* Listeners */
// on_load.push(()=>{
window.addEventListener("load", () => {
  for (let i of document.querySelectorAll(".tab_switchers")) {
    // Handling individual switchers (page can have as many as needed)
    var S = i.selectAll(".tab_switcher");
    var T = i.nextElementSibling.selectAll(".tab");
    for (let _i = 0; _i < S.length; _i++) {
      var j = S[_i];
      j.onclick = () => {
        for (let s of [...S, ...T]) {
          s.classList.remove("active");
        }
        console.log(j);
        S[_i].classList.add("active");
        T[_i].classList.add("active");
      };
    }
  }

  // upload listeners
  for (let i of document.querySelectorAll(".upload_box")) {
    i.querySelector(".before_upload button.button").onclick = (e) => {
      var target = e.target.dataset.target;
      var f_el = document.getElementById(target);
      f_el.click();
      f_el.onchange = () => {
        var title = "";
        var size = "";
        var file = f_el.files[0];
        if (file) {
          title = file.name;
        }
        i.classList.toggle("uploading");
        i.querySelector(".upload_progress .title").innerHTML = title;
        if (file.size > 999999) {
          size = Math.round(file.size / 1000000, 1) + "MB";
        } else if (file.size > 999) {
          size = Math.round(file.size / 1000, 1) + "KB";
        } else {
          size = file.size + "B";
        }
        i.querySelector(
          ".upload_progress .progress"
        ).innerHTML = `${size} of ${size}`;
        i.querySelector(".upload_progress .progressbar .progress").style.width =
          "100%";
      };
    };
    i.querySelector(".upload_progress .cancel_button").onclick = () => {
      i.classList.toggle("uploading");
    };
  }

  for (let i of document.querySelectorAll(".upload_photo")) {
    var f_el = i.querySelector('input[type="file"]');
    f_el.onchange = (e) => {
      getBase64(e.target.files[0]).then((data) => {
        i.style.backgroundImage = `url(${data})`;
      });
    };
  }

  // Custom Radio

  for (let i of document.querySelectorAll(".radio")) {
    i.innerHTML = `<svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="1.17578" width="19" height="19" rx="9.5" fill="#F9F5FF"/><circle cx="10" cy="10.6758" r="6" fill="#336AEA"/><rect x="0.5" y="1.17578" width="19" height="19" rx="9.5" stroke="#336AEA"/></svg>`;
    function _callback(el, status) {
      var callback = el.dataset.callback;
      if (callback) {
        window[callback](el, status);
      }
    }
    i.onclick = () => {
      var id = i.dataset.radioId;
      for (let j of document.querySelectorAll(
        `.radio[data-radio-id="${id}"]`
      )) {
        if (j != i) {
          _callback(j, false);
        }
        j.classList.remove("active");
      }
      i.classList.add("active");
      _callback(i, true);
    };
    if (i.classList.contains("default")) {
      i.click();
    }
  }
});

/* Validations */
HTMLElement.prototype.validate = function (arg = []) {
  var rules = [];
  errors = false;
  form = this.findParent("form");

  if (typeof arg == "string") {
    rules.push(arg);
  } else {
    rules = arg;
  }
  for (let i of rules) {
    if (window["tm_validate_" + i]) {
      errors = errors || window["tm_validate_" + i](this);
    }
  }
  if (!errors) {
    form.submit();
  }
};
/* Validation Functions */
function tm_validate_resetErrors() {
  if (typeof form == "undefined") {
    form = el.findParent("form");
  }
  for (let i of form.selectAll(".has_error")) {
    i.classList.remove("has_error");
  }
}
function tm_validate_basic(el) {
  var inner_error = false;
  if (typeof form == "undefined") {
    form = el.findParent("form");
  }

  tm_validate_resetErrors();

  return (
    tm_validate_required(el) ||
    tm_validate_email(el) ||
    tm_validate_password(el)
  );
}
function tm_validate_required(el) {
  var i = el;
  var inner_error = false;
  if (typeof form == "undefined") {
    form = el.findParent("form");
  }
  tm_validate_resetErrors();
  for (let i of form.selectAll("*[required]")) {
    if (!i.value && !i.checked) {
      inner_error = true;
      i.classList.add("has_error");
    }
  }
  if (inner_error) {
    notifier.alert("Please fill all required fields");
  }
  return inner_error;
}
function tm_validate_register(el) {
  // no special validation here
  return false;
}
function tm_validate_email(el) {
  var i = el;
  var inner_error = false;
  tm_validate_resetErrors();
  if (typeof form == "undefined") {
    form = el.findParent("form");
  }
  for (let i of form.selectAll('*[type="email"')) {
    var email = i.value;
    if (!email) {
      inner_error = true;
      i.classList.add("has_error");
      notifier.alert("Email is required");
    }
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      inner_error = true;
      i.classList.add("has_error");
      notifier.alert("Email is invalid");
    }
  }
  return inner_error;
}
function tm_validate_password(el) {
  var i = el;
  var inner_error = false;
  tm_validate_resetErrors();
  if (typeof form == "undefined") {
    form = el.findParent("form");
  }

  var lengthPattern = /^.{8,}$/;
  var capitalPattern = /[A-Z]/;
  var smallPattern = /[a-z]/;
  var numberPattern = /[0-9]/;
  var symbolPattern = /[!@#$%^&*()_+{}|:"<>?`\-=[\]\\;',./]/;

  for (let i of form.querySelectorAll('input[type="password"]')) {
    var password = i.value;

    if (!password) {
      // password doesn't has to be required (that's done in 'required' validation)
      continue;
    }

    if (
      !(
        lengthPattern.test(password) &&
        capitalPattern.test(password) &&
        smallPattern.test(password) &&
        numberPattern.test(password) &&
        symbolPattern.test(password)
      )
    ) {
      inner_error = true;
      i.classList.add("has_error");
      notifier.alert(
        "Password must be at least 8 characters with symbols, Capitals, and numbers"
      );
    }
  }
  return inner_error;
}
function tm_validate_confirm_password(el) {
  var i = el;
  var inner_error = false;
  tm_validate_resetErrors();
  if (typeof form == "undefined") {
    form = el.findParent("form");
  }

  var pass = form.querySelector('input[name="password"]');
  var confirm_pass = form.querySelector('input[name="password_confirmation"]');
  if (pass.value != confirm_pass.value) {
    inner_error = true;
    confirm_pass.classList.add("has_error");
    notifier.alert("Password and confirm password must be same.");
  }
  return inner_error;
}
function tm_validate_profile_step_2(el) {
  var inner_error = false;
  for (let i of document.querySelectorAll(".field.required.border-red-600")) {
    i.classList.remove("border-red-600");
  }
  for (let i of document.querySelectorAll(".field.required")) {
    for (let j of i.querySelectorAll("input")) {
      if (
        !j.value &&
        !(j.files && j.files[0]) &&
        !j.classList.contains("prefilled") & !j.classList.contains("disabled")
      ) {
        i.classList.add("border-red-600");
        inner_error = true;
      }
    }
  }
  if (inner_error) {
    notifier.alert("Please fill all required fields.");
  }
  return inner_error;
}

function tm_validate_profile_step_3(el) {
  var inner_error = false;
  tm_validate_resetErrors();
  var method = document.querySelector("#payment_option").value;

  function showError(element, message) {
    inner_error = true;
    element.classList.add("has_error");
    notifier.alert(message);
  }

  if (method == "bank") {
    // var required = ["bank_name", "account_number", "account_name", "bsb"];
    // for (let i of required) {
    //   var e = document.getElementById(i);
    //   if (!e.value) {
    //     showError(e, "Please fill in this required field.");
    //   }
    // }

    var bank_receipt = document.querySelector('#bank_receipt');
    if (bank_receipt.files.length == 0) {
    	showError(bank_receipt, 'Please attach the bank receipt.');
    }
  } else {
    var card_number = document.getElementById("card_number");
    var card_name = document.getElementById("card_name");
    var cvv = document.getElementById("cvv");
    var expiry_month = document.getElementById("expiry_month");
    var expiry_year = document.getElementById("expiry_year");

    var required = [
      {
        element: card_number,
        message: "Please provide a valid 16-digit card number.",
      },
      { element: card_name, message: "Please enter the name on the card." },
      { element: cvv, message: "Please enter a valid 3-digit CVV code." },
      {
        element: expiry_month,
        message: "Please enter a valid expiry month (01 - 12).",
      },
      { element: expiry_year, message: "Please enter a valid expiry year." },
    ];

    for (let e of required) {
      if (!e.element.value) {
        showError(e.element, e.message);
      }
    }

    if (card_number.value.length !== 16 || isNaN(card_number.value)) {
      showError(card_number, "Please provide a valid 16-digit card number.");
    }

    if (cvv.value.length !== 3 || isNaN(cvv.value)) {
      showError(cvv, "Please enter a valid 3-digit CVV code.");
    }

    // Get last 2 digits of current year
    var currentYear = new Date().getFullYear() % 100;

    var enteredYear = parseInt(expiry_year.value, 10);

    if (
      isNaN(expiry_month.value) ||
      expiry_month.value < 1 ||
      expiry_month.value > 12 ||
      isNaN(enteredYear) ||
      enteredYear < currentYear ||
      enteredYear > currentYear + 20
    ) {
      showError(expiry_month, "Please enter a valid expiry month (01 - 12).");
      showError(expiry_year, "Please enter a valid expiry year.");
    }
  }

  var terms = document.getElementById("terms");
  if (!inner_error && !terms.checked) {
    showError(terms, "You must agree to the terms.");
  }

  if (inner_error) {
    notifier.alert("Please fill all required fields.");
  }

  return inner_error;
}
function tm_validate_listing_payment(el) {
  var inner_error = false;
  tm_validate_resetErrors();
  var method = document.querySelector("#payment_option").value;

  function showError(element, message) {
    inner_error = true;
    element.classList.add("has_error");
    notifier.alert(message);
  }

  if (method == "bank") {
    var required = ["bank_name", "account_number", "account_name", "bsb"];
    for (let i of required) {
      var e = document.getElementById(i);
      if (!e.value) {
        showError(e, "Please fill in this required field.");
      }
    }

    var bank_receipt = document.querySelector("#bank_receipt");
    if (bank_receipt.files[0]) {
      showError(bank_receipt, "Please remove the attached bank receipt.");
    }
  } else {
    var card_number = document.getElementById("card");
    var card_name = document.getElementById("card-holder");
    var cvv = document.getElementById("cvv_number");
    var expiry_month = document.getElementById("expiry_month");
    var expiry_year = document.getElementById("expiry_year");

    var required = [
      {
        element: card_number,
        message: "Please provide a valid 16-digit card number.",
      },
      { element: card_name, message: "Please enter the name on the card." },
      { element: cvv, message: "Please enter a valid 3-digit CVV code." },
      {
        element: expiry_month,
        message: "Please enter a valid expiry month (01 - 12).",
      },
      { element: expiry_year, message: "Please enter a valid expiry year." },
    ];

    for (let e of required) {
      if (!e.element.value) {
        showError(e.element, e.message);
      }
    }

    if (card_number.value.length !== 16 || isNaN(card_number.value)) {
      showError(card_number, "Please provide a valid 16-digit card number.");
    }

    if (cvv.value.length !== 3 || isNaN(cvv.value)) {
      showError(cvv, "Please enter a valid 3-digit CVV code.");
    }

    // Get last 2 digits of current year
    var currentYear = new Date().getFullYear() % 100;

    var enteredYear = parseInt(expiry_year.value, 10);

    if (
      isNaN(expiry_month.value) ||
      expiry_month.value < 1 ||
      expiry_month.value > 12 ||
      isNaN(enteredYear) ||
      enteredYear < currentYear ||
      enteredYear > currentYear + 20
    ) {
      showError(expiry_month, "Please enter a valid expiry month (01 - 12).");
      showError(expiry_year, "Please enter a valid expiry year.");
    }
  }

  var terms = document.getElementById("terms");
  if (!inner_error && !terms.checked) {
    showError(terms, "You must agree to the terms.");
  }

  if (inner_error) {
    notifier.alert("Please fill all required fields.");
  }

  return inner_error;
}
function tm_copy_code(element) {
  var input = $(`#${element}`);

  if (input) {
    var $temp = $("<input>");
    $("body").append($temp);
    $temp.val($(input).val()).select();
    document.execCommand("copy");
    $temp.remove();
    notifier.success("Copied.");
  }
}

window.onload = () => {
  console.log(onload);
  for (let i of on_load) {
    i();
  }
};

// /////////////////////////////////
