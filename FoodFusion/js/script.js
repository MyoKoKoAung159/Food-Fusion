const registerForm = document.getElementById("registerForm");
const errorMessagesDiv = document.getElementById("errorMessages");

registerForm.addEventListener("submit", (e) => {
  e.preventDefault(); // Prevent form submission to handle validation
  let message = [];
  const firstName = document.getElementById("first_name").value.trim();
  const lastName = document.getElementById("last_name").value.trim();
  const email = document.getElementById("regiseterEmail").value.trim();
  const password = document.getElementById("registerPassword").value.trim();
  const confirmPassword = document
    .getElementById("registerCPassword")
    .value.trim();

  if (!firstName) {
    message.push("First Name is required");
  }
  if (!lastName) {
    message.push("Last Name is required");
  }
  if (!email) {
    message.push("Email is required!");
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    message.push("Invalid email format");
  }
  if (!password) {
    message.push("Password is required");
  } else if (password.length < 6) {
    message.push("Password must be at least 6 characters");
  }
  if (password !== confirmPassword) {
    message.push("Passwords do not match");
  }

  if (message.length > 0) {
    errorMessagesDiv.innerHTML = message.join("<br>");
  } else {
    errorMessagesDiv.innerHTML = ""; // Clear errors
    registerForm.submit(); // Submit the form if no errors
  }
});

if (localStorage.getItem("cookiesAccepted")) {
  document.getElementById("cookieConsent").style.display = "none";
} else {
  // Show the cookie consent banner if not accepted
  document.getElementById("cookieConsent").style.display = "block";
}

// Handle cookie consent acceptance
document.getElementById("acceptCookies").addEventListener("click", function () {
  document.getElementById("cookieConsent").style.display = "none";
  localStorage.setItem("cookiesAccepted", "true");
});

const textContent = [
  {
      heading: "Welcome to FoodFusion",
      paragraph: "Your hub for culinary creativity and community. Explore, share, and celebrate the art of cooking!",
  },
  {
      heading: "Discover New Recipes",
      paragraph: "Unleash your culinary skills with recipes from around the world. Let’s cook something amazing!",
  },
  {
      heading: "Join Our Cooking Community",
      paragraph: "Connect with fellow food enthusiasts and share your passion for delicious meals.",
  },
];

const headingElement = document.getElementById("dynamicHeading");
const paragraphElement = document.getElementById("dynamicParagraph");

const carousel = document.getElementById("customHeroCarousel");
carousel.addEventListener("slid.bs.carousel", function (event) {
  const activeIndex = event.to; // Get the index of the active slide
  headingElement.textContent = textContent[activeIndex].heading;
  paragraphElement.textContent = textContent[activeIndex].paragraph;
});

function toggleContent(postId) {
  var shortContent = document.getElementById('shortContent' + postId);
  var fullContent = document.getElementById('fullContent' + postId);
  var toggleButton = document.getElementById('toggleButton' + postId);

  if (shortContent.style.display === 'none') {
      shortContent.style.display = 'inline';
      fullContent.style.display = 'none';
      toggleButton.innerText = 'See More';
  } else {
      shortContent.style.display = 'none';
      fullContent.style.display = 'inline';
      toggleButton.innerText = 'See Less';
  }
}


