const THEMES = {
  blue: {
    label: "Blue Hat",
    title: "BLUE HAT",
    eyebrow: "01 / DEFENSIVE & BLUE TEAM",
    headline: "Threat detection, packet forensics & resilient defense.",
    greeting: "Welcome back, defender.",
    subtitle: "Sign in to continue your blue team path.",
  },
  white: {
    label: "White Hat",
    title: "WHITE HAT",
    eyebrow: "02 / ETHICAL & WHITE HAT",
    headline: "Authorized testing, ethics & security engineering.",
    greeting: "Welcome back, ethical hacker.",
    subtitle: "Sign in to continue your white hat path.",
  },
  red: {
    label: "Red Hat",
    title: "RED HAT",
    eyebrow: "03 / OFFENSIVE & RED HAT",
    headline: "Adversarial simulation, recon & active probing.",
    greeting: "Welcome back, operator.",
    subtitle: "Sign in to continue your red hat labs.",
  },
};

const STORAGE_KEY = "cyberAcademy.hat";
const SPINNER_DELAY_MS = 200;

function setHat(hat) {
  const key = THEMES[hat] ? hat : "red";

  document.documentElement.dataset.hat = key;
  localStorage.setItem(STORAGE_KEY, key);

  document.querySelectorAll("[data-text]").forEach((el) => {
    const value = THEMES[key][el.dataset.text];
    if (value) el.textContent = value;
  });

  document.querySelectorAll("[data-hat-img]").forEach((img) => {
    img.classList.toggle("active", img.dataset.hatImg === key);
  });

  document.querySelectorAll("[data-set-hat]").forEach((btn) => {
    btn.classList.toggle("active", btn.dataset.setHat === key);
  });

  const radio = document.querySelector(`input[type="radio"][name="team"][value="${key}"]`);
  if (radio) radio.checked = true;

  const hiddenTeam = document.querySelector('input[type="hidden"][name="team"]');
  if (hiddenTeam) hiddenTeam.value = key;
}

document.querySelectorAll("[data-set-hat]").forEach((btn) => {
  btn.addEventListener("click", () => {
    setHat(btn.dataset.setHat);
  });
});

// Handle confirmation prompts without inline onsubmit attributes.
document.querySelectorAll("form[data-confirm]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (!window.confirm(form.dataset.confirm)) {
      event.preventDefault();
    }
  });
});

// Prevent double submits immediately; reveal disabled spinner only after 200ms.
document.querySelectorAll("form[method='POST'], form[method='post']").forEach((form) => {
  if (form.hasAttribute("data-no-loading")) return;

  form.addEventListener("submit", (event) => {
    if (event.defaultPrevented) return;

    if (form.dataset.submitting === "true") {
      event.preventDefault();
      return;
    }

    form.dataset.submitting = "true";
    const submitBtn = form.querySelector("button[type='submit']");
    if (!submitBtn) return;

    window.setTimeout(() => {
      submitBtn.disabled = true;
      if (!submitBtn.querySelector(".btn-spinner")) {
        const spinner = document.createElement("span");
        spinner.className = "btn-spinner";
        spinner.setAttribute("aria-hidden", "true");
        submitBtn.prepend(spinner);
      }
    }, SPINNER_DELAY_MS);
  });
});

const initialHat = document.documentElement.dataset.lockHat === "true"
  ? (document.documentElement.dataset.hat || "red")
  : (localStorage.getItem(STORAGE_KEY) || document.documentElement.dataset.hat || "red");

setHat(initialHat);

// Copy button for Wireshark / Nmap tool command cards on lesson pages.
document.querySelectorAll("[data-copy-target]").forEach((button) => {
  button.addEventListener("click", async () => {
    const target = document.getElementById(button.dataset.copyTarget);
    if (!target || !navigator.clipboard) return;

    try {
      await navigator.clipboard.writeText(target.textContent.trim());
      const original = button.textContent;
      button.textContent = "Copied!";
      window.setTimeout(() => {
        button.textContent = original;
      }, 1500);
    } catch {
      button.textContent = "Copy failed";
    }
  });
});
