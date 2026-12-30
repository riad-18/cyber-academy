const DEFAULT_HATS = {
  blue: {
    label: "Blue Hat",
    title: "BLUE HAT",
    eyebrow: "01 / DEFENSIVE & BLUE TEAM",
    headline: "Threat detection, packet forensics & resilient defense.",
    desc: "Master Wireshark traffic analysis, defensive architecture, and incident response—carried directly into your Academy workspace.",
  },
  white: {
    label: "White Hat",
    title: "WHITE HAT",
    eyebrow: "02 / ETHICAL & WHITE HAT",
    headline: "Authorized testing, ethics & security engineering.",
    desc: "Learn how ethical hackers uncover vulnerabilities responsibly, write clean security reports, and protect real systems.",
  },
  red: {
    label: "Red Hat",
    title: "RED HAT",
    eyebrow: "03 / OFFENSIVE & RED HAT",
    headline: "Adversarial simulation, recon & active probing.",
    desc: "Explore Nmap reconnaissance, attack surface mapping, and offensive security tactics in controlled, beginner-friendly labs.",
  },
};

const STORAGE_KEY = "cyberAcademy.hat";
const $ = (id) => document.getElementById(id);

function loadHats() {
  const root = $("hat-hero-root");
  if (!root || !root.dataset.hats) {
    return DEFAULT_HATS;
  }

  try {
    const parsed = JSON.parse(root.dataset.hats);
    return parsed && typeof parsed === "object" ? { ...DEFAULT_HATS, ...parsed } : DEFAULT_HATS;
  } catch {
    return DEFAULT_HATS;
  }
}

const HATS = loadHats();

function setHat(hat) {
  const key = HATS[hat] ? hat : "red";
  const data = HATS[key];

  document.documentElement.dataset.hat = key;
  localStorage.setItem(STORAGE_KEY, key);

  const heroTitle = $("heroTitle");
  const hatSelectLabel = $("hatSelectLabel");
  const eyebrow = $("eyebrow");
  const headline = $("headline");
  const desc = $("desc");

  if (heroTitle) heroTitle.textContent = data.title;
  if (hatSelectLabel) hatSelectLabel.textContent = data.label;
  if (eyebrow) eyebrow.textContent = data.eyebrow;
  if (headline) headline.textContent = data.headline;
  if (desc) desc.textContent = data.desc;

  document.querySelectorAll("[data-hat-img]").forEach((img) => {
    img.classList.toggle("active", img.dataset.hatImg === key);
  });

  document.querySelectorAll("[data-set-hat]").forEach((el) => {
    el.classList.toggle("active", el.dataset.setHat === key);
  });
}

const btn = $("hatSelectBtn");
const menu = $("hatMenu");

function closeMenu() {
  if (!menu || !btn) return;
  menu.classList.remove("open");
  btn.setAttribute("aria-expanded", "false");
}

document.querySelectorAll("[data-set-hat]").forEach((el) => {
  el.addEventListener("click", () => {
    setHat(el.dataset.setHat);
    closeMenu();
  });
});

if (btn && menu) {
  btn.addEventListener("click", (e) => {
    e.stopPropagation();
    const open = menu.classList.toggle("open");
    btn.setAttribute("aria-expanded", String(open));
  });
  document.addEventListener("click", closeMenu);
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeMenu();
  });
}

setHat(localStorage.getItem(STORAGE_KEY) || "red");
