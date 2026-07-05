document.addEventListener('DOMContentLoaded', () => {
  initNavigation();
  initTestimonialSlider();
  initFAQAccordion();
  initAudioPlayer();
  initContactForm();
  initBookingDrawer();
  highlightActiveNav();
});

/* Navigation Logic */
function initNavigation() {
  const header = document.querySelector('header.site-header');
  const toggle = document.querySelector('.mobile-nav-toggle');
  const nav = document.querySelector('nav.main-nav');

  // Sticky Scroll Header
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });

  // Initial Check in case page is refreshed scrolled
  if (window.scrollY > 50) {
    header.classList.add('scrolled');
  }

  // Mobile Menu Toggle
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      nav.classList.toggle('active');
      const spans = toggle.querySelectorAll('span');
      spans[0].style.transform = nav.classList.contains('active') ? 'rotate(45deg) translate(5px, 5px)' : 'none';
      spans[1].style.opacity = nav.classList.contains('active') ? '0' : '1';
      spans[2].style.transform = nav.classList.contains('active') ? 'rotate(-45deg) translate(7px, -8px)' : 'none';
    });

    // Close nav on menu item click (mobile)
    const navLinks = nav.querySelectorAll('a');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        if (nav.classList.contains('active')) {
          nav.classList.remove('active');
          const spans = toggle.querySelectorAll('span');
          spans[0].style.transform = 'none';
          spans[1].style.opacity = '1';
          spans[2].style.transform = 'none';
        }
      });
    });
  }
}

/* Testimonials Slider */
function initTestimonialSlider() {
  const track = document.querySelector('.testimonials-track');
  const slides = document.querySelectorAll('.testimonial-slide');
  const dotsContainer = document.querySelector('.slider-dots');

  if (!track || slides.length === 0) return;

  let currentIndex = 0;
  const dots = [];

  // Create dots
  dotsContainer.innerHTML = '';
  slides.forEach((_, idx) => {
    const dot = document.createElement('button');
    dot.classList.add('slider-dot');
    if (idx === 0) dot.classList.add('active');
    dot.setAttribute('aria-label', `Go to slide ${idx + 1}`);
    dotsContainer.appendChild(dot);
    dots.push(dot);

    dot.addEventListener('click', () => {
      goToSlide(idx);
    });
  });

  function goToSlide(index) {
    currentIndex = index;
    track.style.transform = `translateX(-${currentIndex * 100}%)`;
    dots.forEach(d => d.classList.remove('active'));
    dots[currentIndex].classList.add('active');
  }

  // Auto slide
  let autoSlideInterval = setInterval(() => {
    let nextIndex = (currentIndex + 1) % slides.length;
    goToSlide(nextIndex);
  }, 7000);

  // Pause auto-sliding on hover
  const sliderWrapper = document.querySelector('.testimonials-slider-wrapper');
  if (sliderWrapper) {
    sliderWrapper.addEventListener('mouseenter', () => clearInterval(autoSlideInterval));
    sliderWrapper.addEventListener('mouseleave', () => {
      autoSlideInterval = setInterval(() => {
        let nextIndex = (currentIndex + 1) % slides.length;
        goToSlide(nextIndex);
      }, 7000);
    });
  }
}

/* FAQ Accordion */
function initFAQAccordion() {
  const faqQuestions = document.querySelectorAll('.faq-question');
  
  faqQuestions.forEach(q => {
    q.addEventListener('click', () => {
      const item = q.parentElement;
      const isActive = item.classList.contains('active');
      
      // Close all FAQs
      document.querySelectorAll('.faq-item').forEach(el => {
        el.classList.remove('active');
        el.querySelector('.faq-answer').style.maxHeight = null;
      });
      
      // Toggle current
      if (!isActive) {
        item.classList.add('active');
        const answer = item.querySelector('.faq-answer');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });
}

/* Audio Player */
function initAudioPlayer() {
  const container = document.querySelector('.audio-player-container');
  if (!container) return;

  const playPauseBtn = container.querySelector('.ap-play-pause');
  const playIcon = playPauseBtn.querySelector('.ap-play-icon');
  const pauseIcon = playPauseBtn.querySelector('.ap-pause-icon');
  const titleDisplay = container.querySelector('.ap-info-title');
  const timeDisplay = container.querySelector('.ap-time-current');
  const durationDisplay = container.querySelector('.ap-time-duration');
  const sliderWrapper = container.querySelector('.ap-slider-wrapper');
  const sliderProgress = container.querySelector('.ap-slider-progress');
  
  // Set up mock audio object (we use HTML5 Audio)
  let audio = new Audio();
  let isPlaying = false;
  let activeEpisodeCard = null;

  // Hide pause icon initially
  if (pauseIcon) pauseIcon.style.display = 'none';

  // Listen to episode clicks
  const episodeBtns = document.querySelectorAll('.episode-play-btn');
  episodeBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      const card = btn.closest('.episode-card');
      const audioSrc = card.getAttribute('data-audio');
      const title = card.querySelector('h4').textContent;
      
      if (activeEpisodeCard === card) {
        togglePlay();
      } else {
        // Change audio source
        activeEpisodeCard = card;
        titleDisplay.textContent = title;
        audio.src = audioSrc;
        
        // Reset player UI
        sliderProgress.style.width = '0%';
        timeDisplay.textContent = '00:00';
        durationDisplay.textContent = '--:--';
        
        // Update playlist buttons: change all to play
        episodeBtns.forEach(b => {
          b.innerHTML = '▶';
          b.setAttribute('title', 'Play Episode');
        });
        
        // Play
        audio.play().then(() => {
          isPlaying = true;
          if (playIcon) playIcon.style.display = 'none';
          if (pauseIcon) pauseIcon.style.display = 'block';
          btn.innerHTML = '⏸';
          btn.setAttribute('title', 'Pause Episode');
        }).catch(err => console.log('Audio playback failed: ', err));
      }
    });
  });

  // Core Play/Pause controls
  playPauseBtn.addEventListener('click', togglePlay);

  function togglePlay() {
    if (!audio.src) {
      // Load first episode automatically if none loaded
      const firstCard = document.querySelector('.episode-card');
      if (firstCard) {
        const firstBtn = firstCard.querySelector('.episode-play-btn');
        firstBtn.click();
      }
      return;
    }

    if (isPlaying) {
      audio.pause();
      isPlaying = false;
      if (playIcon) playIcon.style.display = 'block';
      if (pauseIcon) pauseIcon.style.display = 'none';
      if (activeEpisodeCard) {
        activeEpisodeCard.querySelector('.episode-play-btn').innerHTML = '▶';
      }
    } else {
      audio.play().then(() => {
        isPlaying = true;
        if (playIcon) playIcon.style.display = 'none';
        if (pauseIcon) pauseIcon.style.display = 'block';
        if (activeEpisodeCard) {
          activeEpisodeCard.querySelector('.episode-play-btn').innerHTML = '⏸';
        }
      });
    }
  }

  // Audio Events
  audio.addEventListener('loadedmetadata', () => {
    durationDisplay.textContent = formatTime(audio.duration);
  });

  audio.addEventListener('timeupdate', () => {
    const percent = (audio.currentTime / audio.duration) * 100;
    sliderProgress.style.width = `${percent}%`;
    timeDisplay.textContent = formatTime(audio.currentTime);
  });

  audio.addEventListener('ended', () => {
    isPlaying = false;
    if (playIcon) playIcon.style.display = 'block';
    if (pauseIcon) pauseIcon.style.display = 'none';
    sliderProgress.style.width = '0%';
    timeDisplay.textContent = '00:00';
    if (activeEpisodeCard) {
      activeEpisodeCard.querySelector('.episode-play-btn').innerHTML = '▶';
    }
  });

  // Slider Dragging
  sliderWrapper.addEventListener('click', (e) => {
    if (!audio.src || !audio.duration) return;
    const rect = sliderWrapper.getBoundingClientRect();
    const clickX = e.clientX - rect.left;
    const width = rect.width;
    const percent = clickX / width;
    audio.currentTime = percent * audio.duration;
  });

  function formatTime(seconds) {
    if (isNaN(seconds)) return '00:00';
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
  }
}

/* Contact Form Handle */
function initContactForm() {
  const forms = document.querySelectorAll('form.contact-form, #themeContactForm');
  forms.forEach(form => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : 'Submit';
      
      if (submitBtn) {
        submitBtn.innerHTML = 'Sending...';
        submitBtn.disabled = true;
      }
      
      // Prepare form data
      const formData = new FormData();
      formData.append('action', 'reiki_academy_send_contact');
      formData.append('name', form.querySelector('#con-name') ? form.querySelector('#con-name').value : '');
      formData.append('email', form.querySelector('#con-email') ? form.querySelector('#con-email').value : '');
      formData.append('phone', form.querySelector('#con-phone') ? form.querySelector('#con-phone').value : '');
      formData.append('interest', form.querySelector('#con-interest') ? form.querySelector('#con-interest').value : '');
      formData.append('message', form.querySelector('#con-message') ? form.querySelector('#con-message').value : '');

      // Send via fetch to WordPress admin-ajax.php
      fetch('/wp-admin/admin-ajax.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          if (submitBtn) {
            submitBtn.innerHTML = '✦ Received';
            submitBtn.style.backgroundColor = 'var(--color-forest)';
            submitBtn.style.borderColor = 'var(--color-forest)';
          }
          
          showNotification(data.data.message || '✦ Message received with peace. We will connect soon.', 'success');
          form.reset();
          
          setTimeout(() => {
            if (submitBtn) {
              submitBtn.innerHTML = originalText;
              submitBtn.disabled = false;
              submitBtn.style.backgroundColor = '';
              submitBtn.style.borderColor = '';
            }
          }, 3000);
        } else {
          showNotification(data.data.message || 'Error sending message. Please try again.', 'error');
          if (submitBtn) {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
          }
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showNotification('Network error. Please try again later.', 'error');
        if (submitBtn) {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }
      });
    });
  });

  // Handle newsletter form mock success animation
  const newsForms = document.querySelectorAll('form.newsletter-form');
  newsForms.forEach(form => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : 'Subscribe';
      
      if (submitBtn) {
        submitBtn.innerHTML = 'Sending...';
        submitBtn.disabled = true;
      }
      
      setTimeout(() => {
        if (submitBtn) {
          submitBtn.innerHTML = '✦ Subscribed';
          submitBtn.style.backgroundColor = 'var(--color-forest)';
          submitBtn.style.borderColor = 'var(--color-forest)';
        }
        showNotification('✦ Thank you for joining our community!', 'success');
        form.reset();
        
        setTimeout(() => {
          if (submitBtn) {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            submitBtn.style.backgroundColor = '';
            submitBtn.style.borderColor = '';
          }
        }, 3000);
      }, 1000);
    });
  });

  function showNotification(message, type) {
    const popup = document.createElement('div');
    popup.style.position = 'fixed';
    popup.style.bottom = '30px';
    popup.style.right = '30px';
    popup.style.backgroundColor = type === 'success' ? 'var(--color-forest)' : '#b03a2e';
    popup.style.color = 'var(--color-cream)';
    popup.style.padding = '1rem 2rem';
    popup.style.borderRadius = '30px';
    popup.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
    popup.style.zIndex = '9999';
    popup.style.fontFamily = 'var(--font-body)';
    popup.style.fontSize = '0.9rem';
    popup.style.opacity = '0';
    popup.style.transform = 'translateY(10px)';
    popup.style.transition = 'all 0.5s ease';
    popup.innerHTML = message;
    
    document.body.appendChild(popup);
    
    popup.offsetHeight;
    popup.style.opacity = '1';
    popup.style.transform = 'translateY(0)';
    
    setTimeout(() => {
      popup.style.opacity = '0';
      popup.style.transform = 'translateY(10px)';
      setTimeout(() => popup.remove(), 500);
    }, 4000);
  }
}

/* Highlight Active Page in Nav */
function highlightActiveNav() {
  const navItems = document.querySelectorAll('nav.main-nav ul li');
  const footerItems = document.querySelectorAll('.footer-col ul li');
  const path = window.location.pathname;
  const page = path.split('/').pop() || 'index.html';

  function matchItem(items) {
    items.forEach(li => {
      const link = li.querySelector('a');
      if (!link) return;
      
      const href = link.getAttribute('href');
      
      // Remove active first
      li.classList.remove('active');
      
      if (href === page || (page === 'index.html' && href === '#') || (href === './' && page === 'index.html')) {
        li.classList.add('active');
      }
    });
  }

  matchItem(navItems);
  matchItem(footerItems);
}

/* Booking Drawer Logic */
function initBookingDrawer() {
  const overlay = document.getElementById('bookingDrawerOverlay');
  const drawer = document.getElementById('bookingDrawer');
  const closeBtn = document.getElementById('bookingDrawerClose');
  const bookingForm = document.getElementById('bookingDrawerForm');
  const successState = document.getElementById('bookingDrawerSuccess');
  
  if (!overlay || !drawer) return;

  const triggerButtons = document.querySelectorAll('.btn-book-session, a[href="#book-session"]');
  
  triggerButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      window.location.href = '/contact/';
    });
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', closeDrawer);
  }

  overlay.addEventListener('click', closeDrawer);

  function openDrawer() {
    overlay.classList.add('active');
    drawer.classList.add('active');
    document.body.style.overflow = 'hidden';
    if (bookingForm) bookingForm.style.display = 'block';
    if (successState) successState.style.display = 'none';
  }

  function closeDrawer() {
    overlay.classList.remove('active');
    drawer.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (bookingForm) {
    bookingForm.addEventListener('submit', (e) => {
      e.preventDefault();
      
      const submitBtn = bookingForm.querySelector('button[type="submit"]');
      const originalText = submitBtn ? submitBtn.innerHTML : 'Submit';
      
      if (submitBtn) {
        submitBtn.innerHTML = 'Sending...';
        submitBtn.disabled = true;
      }

      setTimeout(() => {
        bookingForm.style.display = 'none';
        if (successState) successState.style.display = 'block';
        bookingForm.reset();

        setTimeout(() => {
          closeDrawer();
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
          }
        }, 3000);
      }, 1500);
    });
  }
}
