(function () {
	'use strict';

	var data = window.alqiyamaData || { ajaxUrl: '', nonce: '', todayRate: 0, rateAvailable: false, ratesByPurity: {}, lang: 'default', defaultTaKeys: [], i18n: {}, branchMaps: {} };
	var currentLang = (data.lang === 'ta' || data.lang === 'en' || data.lang === 'default') ? data.lang : 'default';
	var defaultTaSet = Array.isArray(data.defaultTaKeys) ? data.defaultTaKeys : [];

	function effectiveLangForKey(lang, key) {
		if (lang === 'ta') return 'ta';
		if (lang === 'en') return 'en';
		return defaultTaSet.indexOf(key) !== -1 ? 'ta' : 'en';
	}

	function t(key) {
		var eff = effectiveLangForKey(currentLang, key);
		var dict = (data.i18n && data.i18n[eff]) ? data.i18n[eff] : {};
		if (dict && Object.prototype.hasOwnProperty.call(dict, key)) {
			return dict[key];
		}
		var fallback = (data.i18n && data.i18n.en) ? data.i18n.en : {};
		return (fallback && Object.prototype.hasOwnProperty.call(fallback, key)) ? fallback[key] : key;
	}

	function saveLangCookie(lang) {
		try {
			localStorage.setItem('alqiyama_lang', lang);
		} catch (e) {}
		document.cookie = 'alqiyama_lang=' + encodeURIComponent(lang) + ';path=/;max-age=31536000;SameSite=Lax';
	}

	function applyLanguage(lang, persist) {
		if (lang !== 'default' && lang !== 'en' && lang !== 'ta') return;
		currentLang = lang;
		data.lang = lang;
		if (persist) saveLangCookie(lang);

		var htmlLang = (lang === 'ta') ? 'ta' : 'en';
		document.documentElement.setAttribute('lang', htmlLang);
		if (data.i18n && data.i18n[htmlLang] && data.i18n[htmlLang].seo_title) {
			document.title = data.i18n[htmlLang].seo_title;
		}

		document.querySelectorAll('[data-i18n]').forEach(function (el) {
			var key = el.getAttribute('data-i18n');
			if (key) el.textContent = t(key);
		});

		document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
			var key = el.getAttribute('data-i18n-placeholder');
			if (key) el.setAttribute('placeholder', t(key));
		});

		document.querySelectorAll('[data-i18n-aria]').forEach(function (el) {
			var key = el.getAttribute('data-i18n-aria');
			if (key) el.setAttribute('aria-label', t(key));
		});

		var branchLang = (lang === 'ta') ? 'ta' : 'en';
		var branchNames = (data.branchMaps && data.branchMaps.names && data.branchMaps.names[branchLang]) ? data.branchMaps.names[branchLang] : {};
		document.querySelectorAll('[data-branch-raw]').forEach(function (el) {
			var raw = el.getAttribute('data-branch-raw') || '';
			var upper = raw.trim().toUpperCase();
			el.textContent = branchNames[upper] || raw;
		});

		var branchAddrs = (data.branchMaps && data.branchMaps.addresses && data.branchMaps.addresses[branchLang]) ? data.branchMaps.addresses[branchLang] : {};
		document.querySelectorAll('[data-branch-addr-raw]').forEach(function (el) {
			var raw = el.getAttribute('data-branch-addr-raw') || '';
			el.textContent = branchAddrs[raw] || raw;
		});

		var calcRateDisp = document.getElementById('calcRateDisplay');
		if (data.rateAvailable && data.todayRate > 0) {
			calcRateDisp && (calcRateDisp.textContent = '₹' + formatINR(data.todayRate) + ' ' + t('rate_unit_g'));
		} else {
			calcRateDisp && (calcRateDisp.textContent = t('unavailable_short'));
		}
		if (typeof updatePurityPrices === 'function') updatePurityPrices();

		var calcWDisp = document.getElementById('calcWeightDisplay');
		var calcWInp = document.getElementById('calcGoldWeight');
		if (calcWDisp) {
			var wVal = calcWInp ? parseFloat(String(calcWInp.value || '').trim()) : NaN;
			var cleanW = (!isNaN(wVal) && wVal > 0 && wVal <= 100000) ? Number(wVal.toFixed(3)).toString() : '0';
			calcWDisp.textContent = cleanW + ' ' + t('unit_g_short');
		}

		document.querySelectorAll('.lang-btn').forEach(function (btn) {
			var isMatch = btn.getAttribute('data-lang') === lang;
			btn.classList.toggle('is-active', isMatch);
			btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
		});
	}

	document.querySelectorAll('.lang-btn').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var nextLang = btn.getAttribute('data-lang');
			if (nextLang) {
				applyLanguage(nextLang === currentLang ? 'default' : nextLang, false);
			}
		});
	});

	(function clearLegacyLangStorage() {
		try {
			localStorage.removeItem('alqiyama_lang');
		} catch (e) {}
		document.cookie = 'alqiyama_lang=;path=/;max-age=0;SameSite=Lax';
	})();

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

	// Gold Calculator & Form Sync (Estimated Total is shown ONLY after backend inquiry submission)
	var calcWeightInput = document.getElementById('calcGoldWeight');
	var inquiryWeightInput = document.getElementById('inquiryWeight');
	var calcWeightDisplay = document.getElementById('calcWeightDisplay');
	var calcEstimatedRow = document.getElementById('calcEstimatedRow');
	var calcTotalDisplay = document.getElementById('calcEstimatedTotal');
	var calcWeightError = document.getElementById('calcWeightError');

	function hideEstimatedTotal() {
		if (calcEstimatedRow) calcEstimatedRow.hidden = true;
		if (calcTotalDisplay) calcTotalDisplay.textContent = '';
	}

	function updateCalculation(sourceValue, syncTarget) {
		var raw = String(sourceValue || '').trim();
		var weight = parseFloat(raw);

		if (calcWeightError) calcWeightError.textContent = '';
		hideEstimatedTotal();

		if (!data.rateAvailable || data.todayRate <= 0) {
			return;
		}

		if (raw === '') {
			if (calcWeightDisplay) calcWeightDisplay.textContent = '0 ' + t('unit_g_short');
			if (syncTarget && syncTarget.value !== '') syncTarget.value = '';
			return;
		}

		if (isNaN(weight) || weight <= 0 || weight > 100000) {
			if (calcWeightError) calcWeightError.textContent = t('err_weight');
			if (calcWeightDisplay) calcWeightDisplay.textContent = '0 ' + t('unit_g_short');
			return;
		}

		var cleanWeight = Number(weight.toFixed(3)).toString();

		if (calcWeightDisplay) calcWeightDisplay.textContent = cleanWeight + ' ' + t('unit_g_short');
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

	// Purity-based Today's Price & Purchase Price display
	var purityInput = document.getElementById('inquiryPurity');
	var rateReadonly = document.getElementById('inquiryRateReadonly');
	var purchaseReadonly = document.getElementById('inquiryPurchaseReadonly');
	var errPurity = document.getElementById('errPurity');

	function updatePurityPrices() {
		var purity = purityInput ? purityInput.value : '';
		if (!purity) {
			if (rateReadonly) rateReadonly.value = t('field_purity_opt');
			if (purchaseReadonly) purchaseReadonly.value = t('field_purity_opt');
			return;
		}
		var info = (data.ratesByPurity && data.ratesByPurity[purity]) ? data.ratesByPurity[purity] : null;
		if (!info || !info.available) {
			if (rateReadonly) rateReadonly.value = t('unavailable_short');
			if (purchaseReadonly) purchaseReadonly.value = t('unavailable_short');
			return;
		}
		if (rateReadonly) rateReadonly.value = '₹' + formatINR(info.rate) + ' ' + t('rate_unit_g');
		if (purchaseReadonly) purchaseReadonly.value = '₹' + formatINR(info.purchase) + ' ' + t('rate_unit_g');
	}

	if (purityInput) {
		purityInput.addEventListener('change', function () {
			if (errPurity) errPurity.textContent = '';
			updatePurityPrices();
		});
		updatePurityPrices();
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
				errMobile.textContent = t('err_mobile_len') + ' (' + digits.length + '/10).';
			} else if (!normalizeIndianMobile(digits)) {
				errMobile.textContent = t('err_mobile');
			} else {
				errMobile.textContent = '';
			}
		});

		mobileInput.addEventListener('blur', function () {
			var val = mobileInput.value.trim();
			if (val !== '' && !normalizeIndianMobile(val)) {
				errMobile.textContent = t('err_mobile');
			}
		});
	}

	function clearErrors() {
		[errName, errMobile, errWeight, errPurity, errBranch].forEach(function (el) {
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
					formError.textContent = t('err_rate_unavail');
					formError.hidden = false;
				}
				return;
			}

			var name = (document.getElementById('inquiryName').value || '').trim();
			var mobileRaw = (document.getElementById('inquiryMobile').value || '').trim();
			var weight = parseFloat(inquiryWeightInput.value);
			var purity = purityInput ? purityInput.value : '';
			var branchId = document.getElementById('inquiryBranch').value;

			var hasError = false;
			if (name.length < 2) {
				errName.textContent = t('err_name');
				hasError = true;
			}
			if (!normalizeIndianMobile(mobileRaw)) {
				errMobile.textContent = t('err_mobile');
				hasError = true;
			}
			if (isNaN(weight) || weight <= 0 || weight > 100000) {
				errWeight.textContent = t('err_weight');
				hasError = true;
			}
			if (!purity) {
				if (errPurity) errPurity.textContent = t('err_purity');
				hasError = true;
			}
			if (!branchId) {
				errBranch.textContent = t('err_branch');
				hasError = true;
			}

			if (hasError) return;

			submitBtn.disabled = true;
			submitBtn.textContent = t('btn_submitting');

			var body = new URLSearchParams();
			body.append('action', 'alqiyama_submit_inquiry');
			body.append('nonce', data.nonce);
			body.append('lang', currentLang);
			body.append('customer_name', name);
			body.append('mobile_number', mobileRaw);
			body.append('gold_weight', String(weight));
			body.append('purity', purity);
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
						var msg = (payload && payload.data && payload.data.message) ? payload.data.message : t('err_submit_fail');
						formError.textContent = msg;
						formError.hidden = false;
						submitBtn.disabled = false;
						submitBtn.textContent = t('btn_submit');
						return;
					}

					var d = payload.data;
					document.getElementById('inquirySuccessMsg').textContent = d.message;
					document.getElementById('successName').textContent = d.customer_name || name;
					document.getElementById('successRef').textContent = d.inquiry_ref;
					document.getElementById('successWeight').textContent = d.formatted_weight || '';
					document.getElementById('successPurity').textContent = d.purity || purity;
					document.getElementById('successRate').textContent = d.formatted_rate || '';
					document.getElementById('successPurchase').textContent = d.formatted_purchase || '';
					document.getElementById('successTotal').textContent = d.formatted_total;
					document.getElementById('successBranch').textContent = d.branch_name;

					if (calcTotalDisplay) calcTotalDisplay.textContent = d.formatted_total;
					if (calcEstimatedRow) calcEstimatedRow.hidden = false;

					form.hidden = true;
					successBox.hidden = false;
				})
				.catch(function () {
					formError.textContent = t('err_network');
					formError.hidden = false;
					submitBtn.disabled = false;
					submitBtn.textContent = t('btn_submit');
				});
		});
	}

	var newInquiryBtn = document.getElementById('newInquiryBtn');
	if (newInquiryBtn && form && successBox) {
		newInquiryBtn.addEventListener('click', function () {
			form.reset();
			updateCalculation('', calcWeightInput);
			updatePurityPrices();
			hideEstimatedTotal();
			successBox.hidden = true;
			form.hidden = false;
			submitBtn.disabled = !data.rateAvailable;
			submitBtn.textContent = t('btn_submit');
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
