// Helper: Returns a unique storage key per logged-in user (or "guest" when not logged in)
function getStorageKey(baseKey) {
  const isLoggedIn = localStorage.getItem("monifyyLoggedIn") === "true";
  const savedUser = JSON.parse(localStorage.getItem("monifyyUser"));
  const prefix = isLoggedIn && savedUser && savedUser.contact ? savedUser.contact : "guest";
  return prefix + "_" + baseKey;
}

// 1. Open and close the slide-out side menu (works on all pages)
function toggleMenu() {
  const sideMenu = document.getElementById("sideMenu");
  const menuOverlay = document.getElementById("menuOverlay");
  if (sideMenu) sideMenu.classList.toggle("open");
  if (menuOverlay) menuOverlay.classList.toggle("open");
}

// 2. Save new expense + category breakdown (runs only when on add_expense.html)
const expenseForm = document.getElementById("expenseForm");
if (expenseForm) {
  expenseForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const amount = Number(document.getElementById("amount").value);
    const oldTotal = Number(localStorage.getItem("extraSpent")) || 0;
    localStorage.setItem("extraSpent", oldTotal + amount);

    // Save amount under the selected category radio button
    const selectedRadio = document.querySelector('input[name="category"]:checked');
    const categoryLabel = selectedRadio ? selectedRadio.value : "Other";

    const categoryMap = {
      "Housing & Rent": "housing",
      "Food": "food",
      "Transportation": "transport",
      "Entertainment": "entertainment",
      "Loans": "loans",
      "Utilities": "utilities",
      "Other": "utilities"
    };

    const key = categoryMap[categoryLabel] || "utilities";
    const categoryTotals = JSON.parse(localStorage.getItem("categoryTotals")) || {
      housing: 0,
      food: 0,
      transport: 0,
      entertainment: 0,
      loans: 0,
      utilities: 0
    };

    categoryTotals[key] = (categoryTotals[key] || 0) + amount;
    localStorage.setItem("categoryTotals", JSON.stringify(categoryTotals));

    window.location.href = "Financial_overview.html";
  });
}

// 3. Update totals & live donut chart (starts at ₹0 for live demo)
const totalExpensesEl = document.getElementById("totalExpenses");
const totalBalanceEl = document.getElementById("totalBalance");
const totalIncomeEl = document.getElementById("totalIncome");

function updateOverviewNumbers() {
  if (!totalExpensesEl || !totalBalanceEl) return;

  const savedIncome = localStorage.getItem("customIncome");
  const income = savedIncome !== null ? Number(savedIncome) : 0;
  const extra = Number(localStorage.getItem("extraSpent")) || 0;

  const totalExpenses = extra;
  const totalBalance = income - totalExpenses;

  if (totalIncomeEl) totalIncomeEl.innerText = "₹" + income.toLocaleString("en-IN");
  totalExpensesEl.innerText = "₹" + totalExpenses.toLocaleString("en-IN");
  totalBalanceEl.innerText = "₹" + totalBalance.toLocaleString("en-IN", { minimumFractionDigits: 2 });
}

function updateSpendingChart() {
  const donut = document.getElementById("spendingDonut");
  if (!donut) return;

  const totals = JSON.parse(localStorage.getItem("categoryTotals")) || {
    housing: 0,
    food: 0,
    transport: 0,
    entertainment: 0,
    loans: 0,
    utilities: 0
  };

  const grandTotal =
    totals.housing +
    totals.food +
    totals.transport +
    totals.entertainment +
    totals.loans +
    totals.utilities;

  // When ₹0 spent yet, show a neutral grey ring and 0% on all colorful labels
  if (grandTotal === 0) {
    donut.style.background = "#e2e8f0";
    ["housing", "food", "transport", "entertainment", "loans", "utilities"].forEach((cat) => {
      const el = document.getElementById("pct-" + cat);
      if (el) el.innerText = "0%";
    });
    return;
  }

  // Calculate percentages for each category
  const pHousing = Math.round((totals.housing / grandTotal) * 100);
  const pFood = Math.round((totals.food / grandTotal) * 100);
  const pTransport = Math.round((totals.transport / grandTotal) * 100);
  const pEntertainment = Math.round((totals.entertainment / grandTotal) * 100);
  const pLoans = Math.round((totals.loans / grandTotal) * 100);
  const pUtilities = Math.max(0, 100 - (pHousing + pFood + pTransport + pEntertainment + pLoans));

  // Update the colorful category text percentages
  document.getElementById("pct-housing").innerText = pHousing + "%";
  document.getElementById("pct-food").innerText = pFood + "%";
  document.getElementById("pct-transport").innerText = pTransport + "%";
  document.getElementById("pct-entertainment").innerText = pEntertainment + "%";
  document.getElementById("pct-loans").innerText = pLoans + "%";
  document.getElementById("pct-utilities").innerText = pUtilities + "%";

  // Update the donut ring slices to match your exact colors
  const s1 = pHousing;
  const s2 = s1 + pFood;
  const s3 = s2 + pTransport;
  const s4 = s3 + pEntertainment;
  const s5 = s4 + pLoans;

  donut.style.background = `conic-gradient(
    #4678f3 0% ${s1}%,
    #b184f5 ${s1}% ${s2}%,
    #f7db56 ${s2}% ${s3}%,
    #f3b165 ${s3}% ${s4}%,
    #eb6b76 ${s4}% ${s5}%,
    #e869c0 ${s5}% 100%
  )`;
}

updateOverviewNumbers();
updateSpendingChart();

// 4. Custom Modal Box to Edit Total Income
const incomeCard = document.getElementById("incomeCard");
const incomeModal = document.getElementById("incomeModal");
const incomeInput = document.getElementById("incomeInput");
const saveIncomeBtn = document.getElementById("saveIncomeBtn");
const cancelIncomeBtn = document.getElementById("cancelIncomeBtn");

if (incomeCard && incomeModal) {
  incomeCard.addEventListener("click", function () {
    const currentIncome = localStorage.getItem("customIncome") || "";
    incomeInput.value = currentIncome;
    incomeModal.classList.add("show");
    incomeInput.focus();
  });

  function saveIncome() {
    const val = incomeInput.value.trim();
    if (val !== "" && !isNaN(val) && Number(val) >= 0) {
      localStorage.setItem("customIncome", Number(val));
      updateOverviewNumbers();
      incomeModal.classList.remove("show");
    }
  }

  saveIncomeBtn.addEventListener("click", saveIncome);

  incomeInput.addEventListener("keydown", function (e) {
    if (e.key === "Enter") saveIncome();
    if (e.key === "Escape") incomeModal.classList.remove("show");
  });

  cancelIncomeBtn.addEventListener("click", function () {
    incomeModal.classList.remove("show");
  });

  incomeModal.addEventListener("click", function (e) {
    if (e.target === incomeModal) {
      incomeModal.classList.remove("show");
    }
  });
}

// 5. Reset everything back to ₹0
const resetBtn = document.getElementById("resetBtn");
if (resetBtn) {
  resetBtn.addEventListener("click", function () {
    localStorage.removeItem("customIncome");
    localStorage.removeItem("extraSpent");
    localStorage.removeItem("categoryTotals");
    updateOverviewNumbers();
    updateSpendingChart();
  });
}

// 7. Sign Up & Log In (localStorage authentication for static demo)
const signupForm = document.querySelector(".signup-form");
if (signupForm) {
  signupForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const inputs = signupForm.querySelectorAll("input");
    const name = inputs[0].value.trim();
    const contact = inputs[1].value.trim();
    const password = inputs[2].value;
    const confirmPassword = inputs[3].value;

    if (password !== confirmPassword) {
      alert("Passwords do not match!");
      return;
    }

    const userData = { name, contact, password };
    localStorage.setItem("monifyyUser", JSON.stringify(userData));
    localStorage.setItem("monifyyLoggedIn", "true");

    window.location.href = "Financial_overview.html";
  });
}

const loginForm = document.querySelector(".login-form");
if (loginForm) {
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const inputs = loginForm.querySelectorAll("input");
    const contact = inputs[0].value.trim();
    const password = inputs[1].value;

    const savedUser = JSON.parse(localStorage.getItem("monifyyUser"));

    // Allow logging in with the signed-up account (or any credentials if demoing directly)
    if (savedUser) {
      if (savedUser.contact === contact && savedUser.password === password) {
        localStorage.setItem("monifyyLoggedIn", "true");
        window.location.href = "Financial_overview.html";
      } else {
        alert("Invalid email/phone or password!");
      }
    } else {
      // Fallback for quick presentation demo if evaluator logs in without signing up first
      localStorage.setItem("monifyyUser", JSON.stringify({ name: contact.split("@")[0], contact, password }));
      localStorage.setItem("monifyyLoggedIn", "true");
      window.location.href = "Financial_overview.html";
    }
  });
}

// 8. Display Logged-In User Name in Side Menu
//    Update Navbar Auth Buttons & Side Menu Profile when Logged In
const savedUser = JSON.parse(localStorage.getItem("monifyyUser"));
const isLoggedIn = localStorage.getItem("monifyyLoggedIn") === "true";

// Hide top-right Log In / Sign Up buttons after login
const navAuthButtons = document.getElementById("navAuthButtons");
if (navAuthButtons && isLoggedIn) {
  navAuthButtons.style.display = "none";
}

// Display Logged-In User Name in Side Menu (with click-to-logout)
const userProfileEl = document.getElementById("userProfileName");
if (userProfileEl && isLoggedIn && savedUser && savedUser.name) {
  userProfileEl.innerText = savedUser.name;
  userProfileEl.title = "Click to Log Out";
  userProfileEl.style.cursor = "pointer";
  userProfileEl.addEventListener("click", function () {
    if (confirm("Log out of " + savedUser.name + "?")) {
      localStorage.removeItem("monifyyLoggedIn");
      window.location.href = "index.html";
    }
  });
}

// Continue as Guest (clears logged-in user and opens Home Page as Guest User)
const guestBtns = document.querySelectorAll(".guest-btn");
guestBtns.forEach((btn) => {
  btn.addEventListener("click", function () {
    localStorage.removeItem("monifyyLoggedIn");
    window.location.href = "index.html";
  });
});