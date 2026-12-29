(function () {
	'use strict';

	var data = window.alqiyamaData || { ajaxUrl: '', nonce: '', todayRate: 0, rateAvailable: false };

	function formatINR(num) {
		var rounded = Math.round(num);
		var str = String(rounded);
		if (str.length <= 3) return str;
		var last3 = str.slice(-3);
		var rest = str.slice(0, -3).replace(/\B(?=(\d{2})+(?!\d))/g, ',');
		return rest + ',' + last3;
	}

	function normalizeIndianMobile(raw) {
		var digits = String(raw || '').replace(/\D+/g, '');
		if (digits.length === 12 && digits.indexOf('91') === 0) {
			digits = digits.slice(2);
		} else if (digits.length === 11 && digits.indexOf('0') === 0) {
			digits = digits.slice(1);
		}
		if (!/^[6-9]\d{9}$/.test(digits)) {
			return null;
		}
		if (/^(\d)\1{9}$/.test(digits)) {
			return null;
		}
		return digits;
	}

	// Sticky Navbar Scroll Effect & Active Link Highlight
	var headerEl = document.querySelector('.site-header');
	var navLinks = document.querySelectorAll('.desktop-nav a:not(.nav-cta)');
	var trackedSections = [];
	navLinks.forEach(function (link) {
		var href = link.getAttribute('href') || '';
		if (href.indexOf('#') === 0) {
			var target = document.getElementById(href.slice(1));
			if (target) trackedSections.push({ link: link, el: target });
		}
	});

	function onScrollUpdate() {
		var y = window.scrollY || window.pageYOffset;
		if (headerEl) {
			if (y > 24) {
				headerEl.classList.add('is-scrolled');
			} else {
				headerEl.classList.remove('is-scrolled');
			}
		}
		if (trackedSections.length) {
			var activeLink = trackedSections[0].link;
			var offset = y + 140;
			trackedSections.forEach(function (item) {
				if (item.el.offsetTop <= offset) {
					activeLink = item.link;
				}
			});
			trackedSections.forEach(function (item) {
				if (item.link === activeLink) {
					item.link.classList.add('nav-pill-active');
				} else {
					item.link.classList.remove('nav-pill-active');
				}
			});
		}
	}
	window.addEventListener('scroll', onScrollUpdate, { passive: true });
	onScrollUpdate();

	// Mobile Navigation Drawer
	var menuBtn = document.getElementById('mobileMenuBtn');
	var drawer = document.getElementById('mobileDrawer');
	if (menuBtn && drawer) {
		menuBtn.addEventListener('click', function () {
			var isHidden = drawer.hasAttribute('hidden');
			if (isHidden) {
				drawer.removeAttribute('hidden');
				menuBtn.setAttribute('aria-expanded', 'true');
			} else {
				drawer.setAttribute('hidden', '');
				menuBtn.setAttribute('aria-expanded', 'false');
			}
		});

		drawer.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				drawer.setAttribute('hidden', '');
				menuBtn.setAttribute('aria-expanded', 'false');
			});
		});
	}

	// Gold Calculator & Form Sync
	var calcWeightInput = document.getElementById('calcGoldWeight');
	var inquiryWeightInput = document.getElementById('inquiryWeight');
	var calcWeightDisplay = document.getElementById('calcWeightDisplay');
	var calcTotalDisplay = document.getElementById('calcEstimatedTotal');
	var inquiryTotalReadonly = document.getElementById('inquiryTotalReadonly');
	var calcWeightError = document.getElementById('calcWeightError');

	function updateCalculation(sourceValue, syncTarget) {
		var raw = String(sourceValue || '').trim();
		var weight = parseFloat(raw);

		if (calcWeightError) calcWeightError.textContent = '';

		if (!data.rateAvailable || data.todayRate <= 0) {
			if (calcTotalDisplay) calcTotalDisplay.textContent = 'Unavailable';
			if (inquiryTotalReadonly) inquiryTotalReadonly.value = 'Unavailable';
			return;
		}

		if (raw === '') {
			if (calcWeightDisplay) calcWeightDisplay.textContent = '0 g';
			if (calcTotalDisplay) calcTotalDisplay.textContent = '₹0';
			if (inquiryTotalReadonly) inquiryTotalReadonly.value = '₹0';
			if (syncTarget && syncTarget.value !== '') syncTarget.value = '';
			return;
		}

		if (isNaN(weight) || weight <= 0 || weight > 100000) {
			if (calcWeightError) calcWeightError.textContent = 'Please enter a valid gold weight greater than 0 grams.';
			if (calcWeightDisplay) calcWeightDisplay.textContent = '0 g';
			if (calcTotalDisplay) calcTotalDisplay.textContent = '₹0';
			if (inquiryTotalReadonly) inquiryTotalReadonly.value = '₹0';
			return;
		}

		var total = weight * data.todayRate;
		var formattedTotal = '₹' + formatINR(total);
		var cleanWeight = Number(weight.toFixed(3)).toString();

		if (calcWeightDisplay) calcWeightDisplay.textContent = cleanWeight + ' g';
		if (calcTotalDisplay) calcTotalDisplay.textContent = formattedTotal;
		if (inquiryTotalReadonly) inquiryTotalReadonly.value = formattedTotal;
		if (syncTarget && syncTarget.value !== raw) {
			syncTarget.value = raw;
		}
	}

	if (calcWeightInput) {
		calcWeightInput.addEventListener('input', function () {
			updateCalculation(calcWeightInput.value, inquiryWeightInput);
		});
	}

	if (inquiryWeightInput) {
		inquiryWeightInput.addEventListener('input', function () {
			updateCalculation(inquiryWeightInput.value, calcWeightInput);
		});
	}

	// Inquiry Form Submission
	var form = document.getElementById('oldGoldInquiryForm');
	var submitBtn = document.getElementById('inquirySubmitBtn');
	var formError = document.getElementById('inquiryFormError');
	var successBox = document.getElementById('inquirySuccessBox');

	var errName = document.getElementById('errName');
	var errMobile = document.getElementById('errMobile');
	var errWeight = document.getElementById('errWeight');
	var errBranch = document.getElementById('errBranch');
	var mobileInput = document.getElementById('inquiryMobile');

	if (mobileInput && errMobile) {
		mobileInput.addEventListener('input', function () {
			var digits = mobileInput.value.replace(/\D+/g, '');
			if (digits.length === 12 && digits.indexOf('91') === 0) {
				digits = digits.slice(2);
			} else if (digits.length === 11 && digits.indexOf('0') === 0) {
				digits = digits.slice(1);
			}
			if (digits.length > 10) {
				digits = digits.slice(0, 10);
			}
			mobileInput.value = digits;

			if (digits.length === 0) {
				errMobile.textContent = '';
			} else if (digits.length < 10) {
				errMobile.textContent = 'Enter all 10 digits (' + digits.length + '/10).';
			} else if (!normalizeIndianMobile(digits)) {
				errMobile.textContent = 'Enter a valid 10-digit Indian mobile number (starts with 6–9).';
			} else {
				errMobile.textContent = '';
			}
		});

		mobileInput.addEventListener('blur', function () {
			var val = mobileInput.value.trim();
			if (val !== '' && !normalizeIndianMobile(val)) {
				errMobile.textContent = 'Enter a valid 10-digit Indian mobile number (starts with 6–9).';
			}
		});
	}

	function clearErrors() {
		[errName, errMobile, errWeight, errBranch].forEach(function (el) {
			if (el) el.textContent = '';
		});
		if (formError) {
			formError.hidden = true;
			formError.textContent = '';
		}
	}

	if (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			clearErrors();

			if (!data.rateAvailable) {
				if (formError) {
					formError.textContent = "Today's gold rate is currently unavailable.";
					formError.hidden = false;
				}
				return;
			}

			var name = (document.getElementById('inquiryName').value || '').trim();
			var mobileRaw = (document.getElementById('inquiryMobile').value || '').trim();
			var weight = parseFloat(inquiryWeightInput.value);
			var branchId = document.getElementById('inquiryBranch').value;

			var hasError = false;
			if (name.length < 2) {
				errName.textContent = 'Please enter your full name.';
				hasError = true;
			}
			if (!normalizeIndianMobile(mobileRaw)) {
				errMobile.textContent = 'Enter a valid 10-digit Indian mobile number (starts with 6–9).';
				hasError = true;
			}
			if (isNaN(weight) || weight <= 0 || weight > 100000) {
				errWeight.textContent = 'Enter a valid gold weight in grams.';
				hasError = true;
			}
			if (!branchId) {
				errBranch.textContent = 'Please select your preferred branch.';
				hasError = true;
			}

			if (hasError) return;

			submitBtn.disabled = true;
			submitBtn.textContent = 'Submitting Inquiry...';

			var body = new URLSearchParams();
			body.append('action', 'alqiyama_submit_inquiry');
			body.append('nonce', data.nonce);
			body.append('customer_name', name);
			body.append('mobile_number', mobileRaw);
			body.append('gold_weight', String(weight));
			body.append('branch_id', branchId);

			fetch(data.ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString(),
				credentials: 'same-origin'
			})
				.then(function (res) { return res.json(); })
				.then(function (payload) {
					if (!payload || !payload.success) {
						var msg = (payload && payload.data && payload.data.message) ? payload.data.message : 'Unable to submit inquiry. Please try again.';
						formError.textContent = msg;
						formError.hidden = false;
						submitBtn.disabled = false;
						submitBtn.textContent = 'Submit Inquiry & Get WhatsApp Link';
						return;
					}

					var d = payload.data;
					document.getElementById('inquirySuccessMsg').textContent = d.message;
					document.getElementById('successRef').textContent = d.inquiry_ref;
					document.getElementById('successBranch').textContent = d.branch_name;
					document.getElementById('successTotal').textContent = d.formatted_total;

					var waBtn = document.getElementById('whatsappInquiryBtn');
					if (d.whatsapp_url) {
						waBtn.href = d.whatsapp_url;
						waBtn.hidden = false;
					} else {
						waBtn.hidden = true;
					}

					form.hidden = true;
					successBox.hidden = false;
				})
				.catch(function () {
					formError.textContent = 'Network error while submitting inquiry. Please try again.';
					formError.hidden = false;
					submitBtn.disabled = false;
					submitBtn.textContent = 'Submit Inquiry & Get WhatsApp Link';
				});
		});
	}

	var newInquiryBtn = document.getElementById('newInquiryBtn');
	if (newInquiryBtn && form && successBox) {
		newInquiryBtn.addEventListener('click', function () {
			form.reset();
			updateCalculation('', calcWeightInput);
			successBox.hidden = true;
			form.hidden = false;
			submitBtn.disabled = !data.rateAvailable;
			submitBtn.textContent = 'Submit Inquiry & Get WhatsApp Link';
		});
	}

	// Hero 3-Image Video-Style Crossfade Showcase
	var heroShowcase = document.getElementById('heroShowcase');
	if (heroShowcase) {
		var slides = heroShowcase.querySelectorAll('.hero-slide');
		var thumbs = heroShowcase.querySelectorAll('.hero-thumb-btn');
		var currentSlide = 0;
		var slideTimer = null;

		function showHeroSlide(index) {
			if (!slides.length) return;
			currentSlide = (index + slides.length) % slides.length;
			slides.forEach(function (s, i) {
				s.classList.toggle('is-active', i === currentSlide);
			});
			thumbs.forEach(function (t, i) {
				t.classList.toggle('is-active', i === currentSlide);
			});
		}

		function startHeroAutoplay() {
			stopHeroAutoplay();
			slideTimer = setInterval(function () {
				showHeroSlide(currentSlide + 1);
			}, 3800);
		}

		function stopHeroAutoplay() {
			if (slideTimer) {
				clearInterval(slideTimer);
				slideTimer = null;
			}
		}

		thumbs.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var idx = parseInt(btn.getAttribute('data-slide') || '0', 10);
				showHeroSlide(idx);
				startHeroAutoplay();
			});
		});

		startHeroAutoplay();
	}

	// Smooth Scroll-Reveal Animation
	var revealSelectors = '.about-split-card, .rate-card-panel, .rate-info-card, .rate-mini-card, .luxury-card, .process-card, .branch-card, .contact-info-card, .contact-cta-card';
	var revealEls = document.querySelectorAll(revealSelectors);
	if ('IntersectionObserver' in window && revealEls.length) {
		revealEls.forEach(function (el, idx) {
			el.classList.add('reveal-item');
			el.style.transitionDelay = ((idx % 4) * 70) + 'ms';
		});

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12 });

		revealEls.forEach(function (el) {
			observer.observe(el);
		});
	}
})();
