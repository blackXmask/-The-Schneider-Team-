const themeToggle = document.querySelector("[data-theme-toggle]");
const themeColor = document.querySelector('meta[name="theme-color"]');

function applyTheme(theme, persist = false) {
  document.documentElement.dataset.theme = theme;
  const isDark = theme === "dark";
  themeToggle.setAttribute("aria-pressed", String(isDark));
  const label = isDark ? "Switch to light theme" : "Switch to dark theme";
  themeToggle.setAttribute("aria-label", label);
  themeToggle.title = label;
  themeColor.content = isDark ? "#000000" : "#f2ede2";
  if (persist) localStorage.setItem("dwell-theme", theme);
}

applyTheme(document.documentElement.dataset.theme || "light");
themeToggle.addEventListener("click", () => {
  applyTheme(document.documentElement.dataset.theme === "dark" ? "light" : "dark", true);
});

document.querySelectorAll("a[href]").forEach((link) => {
  const url = new URL(link.href, location.href);
  if (url.hostname.replace(/^www\./, "") !== "techpulsekorea.com") return;
  const slug = decodeURIComponent(url.pathname.split("/").filter(Boolean).pop() || "");
  link.href = slug ? `${location.origin}/?site_page=${encodeURIComponent(slug)}` : `${location.origin}/`;
  link.removeAttribute("target");
  link.removeAttribute("rel");
});

document.querySelectorAll("form[data-demo-form]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const status = form.querySelector(".site-page-form-status");
    if (!form.checkValidity()) {
      form.reportValidity();
      if (status) status.textContent = "Please complete the required fields with valid information.";
      return;
    }
    if (status) status.textContent = "Preview only: nothing was sent or saved. Configure a secure form service before launch.";
    form.reset();
  });
});

const mortgageForm = document.querySelector("#mortgage-form");
if (mortgageForm) {
  const result = document.querySelector("#mortgage-result");
  const calculatePayment = (event) => {
    event?.preventDefault();
    const values = new FormData(mortgageForm);
    const principal = Number(values.get("price")) - Number(values.get("down"));
    const monthlyRate = Number(values.get("rate")) / 1200;
    const months = Number(values.get("years")) * 12;

    if (principal < 0 || !Number.isFinite(principal)) {
      result.textContent = "Down payment must not exceed the purchase price.";
      return;
    }

    const payment = monthlyRate === 0
      ? principal / months
      : principal * monthlyRate / (1 - (1 + monthlyRate) ** -months);
    result.textContent = `Estimated monthly principal and interest: $${payment.toLocaleString("en-US", { maximumFractionDigits: 2 })}`;
  };

  mortgageForm.addEventListener("submit", calculatePayment);
  mortgageForm.querySelectorAll("input,select").forEach((field) => field.addEventListener("input", calculatePayment));
  calculatePayment();
}
