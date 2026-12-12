// 1. Open and close the slide-out side menu (works on all pages)
function toggleMenu() {
  const sideMenu = document.getElementById("sideMenu");
  const menuOverlay = document.getElementById("menuOverlay");
  if (sideMenu) sideMenu.classList.toggle("open");
  if (menuOverlay) menuOverlay.classList.toggle("open");
}

// 2. Save new expense (runs only when on add_expense.html)
const expenseForm = document.getElementById("expenseForm");
if (expenseForm) {
  expenseForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const amount = Number(document.getElementById("amount").value);
    const oldTotal = Number(localStorage.getItem("extraSpent")) || 0;
    localStorage.setItem("extraSpent", oldTotal + amount);
    window.location.href = "Financial_overview.html";
  });
}

// 3. Update totals (runs only when on Financial_overview.html)
// 3. Update totals (runs only when on Financial_overview.html)
const totalExpensesEl = document.getElementById("totalExpenses");
const totalBalanceEl = document.getElementById("totalBalance");
const totalIncomeEl = document.getElementById("totalIncome");

function updateOverviewNumbers() {
  if (!totalExpensesEl || !totalBalanceEl) return;

  const savedIncome = localStorage.getItem("customIncome");
  const income = savedIncome !== null ? Number(savedIncome) : 60000;
  const extra = Number(localStorage.getItem("extraSpent")) || 0;

  const totalExpenses = 15000 + extra;
  const totalBalance = income - totalExpenses;

  if (totalIncomeEl) totalIncomeEl.innerText = "₹" + income;
  totalExpensesEl.innerText = "₹" + totalExpenses;
  totalBalanceEl.innerText = "₹" + totalBalance;
}

updateOverviewNumbers();

// 4. Click Total Income card to edit income
const incomeCard = document.getElementById("incomeCard");
if (incomeCard) {
  incomeCard.addEventListener("click", function () {
    const currentIncome = localStorage.getItem("customIncome") || 60000;
    const newIncome = prompt("Enter your new Total Income (₹):", currentIncome);

    if (newIncome !== null && newIncome.trim() !== "" && !isNaN(newIncome)) {
      localStorage.setItem("customIncome", Number(newIncome));
      updateOverviewNumbers();
    }
  });
}