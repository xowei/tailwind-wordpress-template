/**
 *
 *
 * @package tailwind_wordpress_template
 * @since 1.0.0
 */

;(function () {
	'use strict'

	/**
	 */
	function initSearch() {
		const searchToggle = document.getElementById('search-toggle')
		const searchWrapper = document.getElementById('search-form-wrapper')
		const searchClose = document.getElementById('search-close')
		const searchField = document.getElementById('search-field')

		if (!searchToggle || !searchWrapper || !searchClose || !searchField) {
			return
		}

		/**
		 */
		function toggleSearch() {
			const isHidden = searchWrapper.classList.contains('opacity-0')

			if (isHidden) {
				searchWrapper.classList.remove('opacity-0', '-translate-y-2', 'pointer-events-none')
				searchWrapper.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto')

				searchToggle.setAttribute('aria-expanded', 'true')

				setTimeout(function () {
					searchField.focus()
				}, 100)
			} else {
				searchWrapper.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto')
				searchWrapper.classList.add('opacity-0', '-translate-y-2', 'pointer-events-none')

				searchToggle.setAttribute('aria-expanded', 'false')
			}
		}

		/**
		 */
		function hideSearch() {
			if (!searchWrapper.classList.contains('opacity-0')) {
				searchWrapper.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto')
				searchWrapper.classList.add('opacity-0', '-translate-y-2', 'pointer-events-none')
				searchToggle.setAttribute('aria-expanded', 'false')
			}
		}

		searchToggle.addEventListener('click', function (e) {
			e.preventDefault()
			toggleSearch()
		})

		searchClose.addEventListener('click', function (e) {
			e.preventDefault()
			hideSearch()
		})

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && searchWrapper && !searchWrapper.classList.contains('opacity-0')) {
				hideSearch()
			}
		})

		document.addEventListener('click', function (e) {
			if (
				searchWrapper &&
				!searchWrapper.classList.contains('opacity-0') &&
				!searchWrapper.contains(e.target) &&
				!searchToggle.contains(e.target)
			) {
				hideSearch()
			}
		})
	}

	/**
	 */
	function initPageLoader() {
		const pageLoader = document.getElementById('page-loader')

		if (!pageLoader) {
			return
		}

		/**
		 */
		function hidePageLoader() {
			pageLoader.classList.remove('opacity-100', 'pointer-events-auto')
			pageLoader.classList.add('opacity-0', 'pointer-events-none')

			setTimeout(function () {
				// pageLoader.style.display = 'none'
			}, 500)
		}

		if (document.readyState === 'complete') {
			setTimeout(hidePageLoader, 300)
		} else {
			window.addEventListener('load', function () {
				setTimeout(hidePageLoader, 300)
			})
		}
	}

	/**
	 */
	function initContentMargin() {
		const content = document.getElementById('content')
		const masthead = document.getElementById('masthead')
		// const colophon = document.getElementById('colophon')
		const wpAdminBar = document.getElementById('wpadminbar')

		if (!content) {
			return
		}

		/**
		 */
		function updateContentMargin() {
			let topMargin = 0

			if (wpAdminBar) {
				// topMargin += wpAdminBar.offsetHeight
			}

			if (masthead) {
				topMargin += masthead.offsetHeight
			}

			content.style.marginTop = topMargin + 'px'

			// if (colophon) {
			// 	const colophonHeight = colophon.offsetHeight

			// 	content.style.marginBottom = colophonHeight + 'px'
			// }
		}

		setTimeout(function () {
			updateContentMargin()
		}, 100)

		let resizeTimer = null
		window.addEventListener('resize', function () {
			if (resizeTimer) {
				clearTimeout(resizeTimer)
			}

			resizeTimer = setTimeout(function () {
				updateContentMargin()
			}, 250)
		})

		window.addEventListener('load', function () {
			setTimeout(function () {
				updateContentMargin()
			}, 100)
		})
	}

	/**
	 */
	function initAnchorLinks() {
		/**
		 * @returns {number} Return value.
		 */
		function getScrollOffset() {
			let offset = 0

			const wpAdminBar = document.getElementById('wpadminbar')
			if (wpAdminBar) {
				offset += wpAdminBar.offsetHeight
			}

			const masthead = document.getElementById('masthead')
			if (masthead) {
				offset += masthead.offsetHeight
			}

			return offset
		}

		/**
		 * @param {Event} e - Parameter value.
		 */
		function handleAnchorClick(e) {
			const link = e.currentTarget
			const href = link.getAttribute('href')

			if (!href || href === '#' || !href.startsWith('#')) {
				return
			}

			const targetId = href.substring(1)
			const targetElement = document.getElementById(targetId)

			if (!targetElement) {
				return
			}

			e.preventDefault()

			const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset

			const offset = getScrollOffset()

			const finalPosition = targetPosition - offset

			window.scrollTo({
				top: finalPosition,
				behavior: 'smooth'
			})

			if (history.pushState) {
				history.pushState(null, '', href)
			} else {
				window.location.hash = href
			}
		}

		/**
		 */
		function scrollToHash() {
			const hash = window.location.hash

			if (!hash || hash === '#') {
				return
			}

			const targetId = hash.substring(1)
			const targetElement = document.getElementById(targetId)

			if (!targetElement) {
				return
			}

			const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset

			const offset = getScrollOffset()

			const finalPosition = targetPosition - offset

			window.scrollTo({
				top: finalPosition,
				behavior: 'auto'
			})
		}

		const anchorLinks = document.querySelectorAll('a[href^="#"]')

		anchorLinks.forEach(function (link) {
			link.addEventListener('click', handleAnchorClick)
		})

		window.addEventListener('load', function () {
			setTimeout(function () {
				scrollToHash()
			}, 100)
		})

		if (document.readyState === 'complete') {
			setTimeout(function () {
				scrollToHash()
			}, 100)
		}
	}

	/**
	 */
	function initContentSlider() {
		const sliders = document.querySelectorAll('.content-slider')

		if (sliders.length === 0) {
			return
		}

		sliders.forEach(function (slider) {
			const track = slider.querySelector('.slider-track')
			const container = slider.querySelector('.slider-container')
			const slides = slider.querySelectorAll('.slider-slide')
			const prevButton = slider.querySelector('.slider-arrow-prev')
			const nextButton = slider.querySelector('.slider-arrow-next')
			const dots = slider.querySelectorAll('.slider-dot')

			if (!track || !container || slides.length === 0) {
				return
			}

			const autoplayIntervalAttr = slider.getAttribute('data-autoplay-interval')
			const autoplayInterval = autoplayIntervalAttr !== null ? parseInt(autoplayIntervalAttr) : 5000
			const transitionSpeed = parseInt(slider.getAttribute('data-transition-speed')) || 500
			const defaultSlidesPerView = parseInt(slider.getAttribute('data-slides-per-view')) || 1
			const defaultSlidesPerGroup = parseInt(slider.getAttribute('data-slides-per-group')) || 1
			const loop = slider.getAttribute('data-loop') === 'true'
			const debug = slider.getAttribute('data-debug') === 'true'

			let responsive = null
			const responsiveAttr = slider.getAttribute('data-responsive')
			if (responsiveAttr) {
				try {
					responsive = JSON.parse(responsiveAttr)
				} catch (e) {
					console.warn('無法解析響應式設定:', e)
				}
			}

			let slidesPerView = defaultSlidesPerView
			let slidesPerGroup = defaultSlidesPerGroup
			let maxIndex = Math.max(0, slides.length - slidesPerView)
			let reachablePositions = []

			track.style.transitionDuration = transitionSpeed + 'ms'

			/**
			 */
			function debugLog() {
				if (debug) {
					console.log.apply(console, arguments)
				}
			}

			let currentIndex = 0
			let autoplayTimer = null
			let isTransitioning = false

			let isDragging = false
			let startX = 0
			let currentX = 0
			let translateX = 0
			let startTranslateX = 0

			let resizeTimer = null

			/**
			 * @returns {Object} { slides_per_view, slides_per_group }
			 */
			function getResponsiveSettings() {
				if (!responsive || typeof responsive !== 'object') {
					return {
						slides_per_view: defaultSlidesPerView,
						slides_per_group: defaultSlidesPerGroup
					}
				}

				const windowWidth = window.innerWidth

				const breakpoints = Object.keys(responsive).map(function(bp) {
					return parseInt(bp)
				}).sort(function(a, b) {
					return a - b
				})

				for (let i = 0; i < breakpoints.length; i++) {
					const breakpoint = breakpoints[i]
					if (windowWidth < breakpoint) {
						return responsive[breakpoint]
					}
				}

				return {
					slides_per_view: defaultSlidesPerView,
					slides_per_group: defaultSlidesPerGroup
				}
			}

			/**
			 * @param {boolean} force - Parameter value.
			 */
			function updateResponsiveSettings(force) {
				const settings = getResponsiveSettings()
				const newSlidesPerView = settings.slides_per_view
				const newSlidesPerGroup = settings.slides_per_group

				if (!force && newSlidesPerView === slidesPerView && newSlidesPerGroup === slidesPerGroup) {
					return
				}

				debugLog('[updateResponsiveSettings] 更新設定', {
					old: { slidesPerView: slidesPerView, slidesPerGroup: slidesPerGroup },
					new: { slidesPerView: newSlidesPerView, slidesPerGroup: newSlidesPerGroup },
					windowWidth: window.innerWidth
				})

				slidesPerView = newSlidesPerView
				slidesPerGroup = newSlidesPerGroup

				maxIndex = Math.max(0, slides.length - slidesPerView)

				reachablePositions = []
				if (maxIndex >= 0) {
					let pos = 0
					while (pos <= maxIndex) {
						reachablePositions.push(pos)
						pos += slidesPerGroup
					}
					if (reachablePositions.length > 0 && reachablePositions[reachablePositions.length - 1] < maxIndex) {
						reachablePositions.push(maxIndex)
					}
				}
				if (slides.length <= slidesPerView && reachablePositions.length === 0) {
					reachablePositions.push(0)
				}

				const slideWidth = 100 / slidesPerView
				slides.forEach(function (slide) {
					slide.style.width = slideWidth + '%'
				})

				updateDots()

				if (currentIndex > maxIndex) {
					currentIndex = maxIndex
				}

				translateX = calculateTranslateX(currentIndex)
				track.style.transition = 'none'
				track.style.transform = 'translateX(' + translateX + '%)'

				updateButtonVisibility()

				const dotsContainer = slider.querySelector('.slider-dots')
				if (slides.length <= slidesPerView) {
					if (prevButton) prevButton.style.display = 'none'
					if (nextButton) nextButton.style.display = 'none'
					if (dotsContainer) dotsContainer.style.display = 'none'
				} else {
					if (prevButton) prevButton.style.display = ''
					if (nextButton) nextButton.style.display = ''
					if (dotsContainer) dotsContainer.style.display = ''
				}
			}

			/**
			 */
			function updateDots() {
				const dotsContainer = slider.querySelector('.slider-dots')
				if (!dotsContainer) return

				const dotClassAttr = slider.getAttribute('data-dot-class') || ''
				const dotActiveClassAttr = slider.getAttribute('data-dot-active-class') || ''

				let dotClass = 'slider-dot'
				if (dotClassAttr) {
					dotClass += ' ' + dotClassAttr
				}

				let totalDots = reachablePositions.length

				if (slides.length <= slidesPerView) {
					totalDots = 1
				}

				dotsContainer.innerHTML = ''

				for (let i = 0; i < totalDots; i++) {
					const dot = document.createElement('button')
					dot.className = dotClass
					if (i === 0) {
						dot.classList.add('active')
						if (dotActiveClassAttr) {
							dot.className += ' ' + dotActiveClassAttr
						}
					}
					dot.setAttribute('data-dot-index', i)
					dot.setAttribute('role', 'tab')
					dot.setAttribute('aria-label', '前往第 ' + (i + 1) + ' 張')
					dot.setAttribute('aria-selected', i === 0 ? 'true' : 'false')

					const span = document.createElement('span')
					span.className = 'sr-only'
					span.textContent = '第 ' + (i + 1) + ' 張'
					dot.appendChild(span)

					dot.addEventListener('click', function (e) {
						e.preventDefault()
						if (i < reachablePositions.length) {
							const targetIndex = reachablePositions[i]
							goToSlide(targetIndex)
							resetAutoplay()
						}
					})

					dotsContainer.appendChild(dot)
				}

				const newDots = dotsContainer.querySelectorAll('.slider-dot')
			}

			/**
			 * @param {number} index - Parameter value.
			 * @returns {number} Return value.
			 */
			function calculateTranslateX(index) {
				const slideWidth = 100 / slidesPerView
				return -index * slideWidth
			}

			/**
			 * @param {number} index - Parameter value.
			 * @param {boolean} smooth - Parameter value.
			 */
			function goToSlide(index, smooth) {
				debugLog('[goToSlide] 開始', {
					index: index,
					smooth: smooth,
					isTransitioning: isTransitioning,
					currentIndex: currentIndex
				})

				if (index === currentIndex && !isTransitioning) {
					debugLog('[goToSlide] 被阻止：目標索引與當前索引相同，且不在過渡中')
					return
				}

				if (isTransitioning && smooth !== false) {
					debugLog('[goToSlide] 被阻止：isTransitioning = true 且 smooth !== false')
					return
				}

				if (!loop) {
					if (index < 0) {
						index = 0
					} else if (index > maxIndex) {
						index = maxIndex
					}
				} else {
					if (index < 0) {
						index = maxIndex
					} else if (index > maxIndex) {
						index = 0
					}
				}

				currentIndex = index

				translateX = calculateTranslateX(currentIndex)

				if (smooth !== false) {
					isTransitioning = true
					track.style.transition = 'transform ' + transitionSpeed + 'ms ease-in-out'
					debugLog('[goToSlide] 設定過渡動畫，isTransitioning = true，將在', transitionSpeed, 'ms 後重置')
				} else {
					track.style.transition = 'none'
					debugLog('[goToSlide] 不使用過渡動畫')
				}

				track.style.transform = 'translateX(' + translateX + '%)'
				debugLog('[goToSlide] 更新位置', {
					currentIndex: currentIndex,
					translateX: translateX,
					transform: track.style.transform
				})

				const activeDotIndex = getCurrentDotIndex()
				const dotsContainer = slider.querySelector('.slider-dots')
				if (dotsContainer) {
					const currentDots = dotsContainer.querySelectorAll('.slider-dot')
					currentDots.forEach(function (dot, i) {
						if (i === activeDotIndex) {
							dot.classList.add('active')
							dot.setAttribute('aria-selected', 'true')
						} else {
							dot.classList.remove('active')
							dot.setAttribute('aria-selected', 'false')
						}
					})
				}

				updateButtonVisibility()

				if (smooth !== false) {
					setTimeout(function () {
						isTransitioning = false
						debugLog('[goToSlide] 過渡動畫完成，isTransitioning = false')
					}, transitionSpeed)
				} else {
					debugLog('[goToSlide] 完成（無過渡動畫）')
				}
			}

			/**
			 */
			function updateButtonVisibility() {
				if (slides.length <= slidesPerView) {
					if (prevButton) prevButton.style.display = 'none'
					if (nextButton) nextButton.style.display = 'none'
					return
				}

				if (!loop) {
					if (prevButton) {
						if (currentIndex === 0) {
							prevButton.style.display = 'none'
						} else {
							prevButton.style.display = ''
						}
					}
					if (nextButton) {
						const currentDotIndex = getCurrentDotIndex()
						if (currentDotIndex >= reachablePositions.length - 1) {
							nextButton.style.display = 'none'
						} else {
							nextButton.style.display = ''
						}
					}
				} else {
					if (prevButton) prevButton.style.display = ''
					if (nextButton) nextButton.style.display = ''
				}
			}

			/**
			 * @returns {number} dot Return value.
			 */
			function getCurrentDotIndex() {
				let currentDotIndex = 0
				for (let i = 0; i < reachablePositions.length; i++) {
					if (reachablePositions[i] <= currentIndex) {
						currentDotIndex = i
					} else {
						break
					}
				}
				debugLog('[getCurrentDotIndex]', {
					currentIndex: currentIndex,
					reachablePositions: reachablePositions,
					currentDotIndex: currentDotIndex
				})
				return currentDotIndex
			}

			/**
			 */
			function nextSlide() {
				debugLog('[nextSlide] 開始', {
					isTransitioning: isTransitioning,
					currentIndex: currentIndex,
					loop: loop
				})

				if (isTransitioning) {
					debugLog('[nextSlide] 被阻止：isTransitioning = true，動畫正在進行中')
					return
				}

				const currentDotIndex = getCurrentDotIndex()

				let nextIndex
				if (loop) {
					const nextDotIndex = (currentDotIndex + 1) % reachablePositions.length
					nextIndex = reachablePositions[nextDotIndex]
				} else {
					const nextDotIndex = Math.min(currentDotIndex + 1, reachablePositions.length - 1)
					nextIndex = reachablePositions[nextDotIndex]
				}

				debugLog('[nextSlide] 計算結果', {
					currentDotIndex: currentDotIndex,
					nextIndex: nextIndex,
					reachablePositions: reachablePositions
				})

				goToSlide(nextIndex)
				resetAutoplay()
			}

			/**
			 */
			function prevSlide() {
				debugLog('[prevSlide] 開始', {
					isTransitioning: isTransitioning,
					currentIndex: currentIndex,
					loop: loop
				})

				if (isTransitioning) {
					debugLog('[prevSlide] 被阻止：isTransitioning = true，動畫正在進行中')
					return
				}

				const currentDotIndex = getCurrentDotIndex()

				let prevIndex
				if (loop) {
					const prevDotIndex = currentDotIndex - 1 < 0 ? reachablePositions.length - 1 : currentDotIndex - 1
					prevIndex = reachablePositions[prevDotIndex]
				} else {
					const prevDotIndex = Math.max(currentDotIndex - 1, 0)
					prevIndex = reachablePositions[prevDotIndex]
				}

				debugLog('[prevSlide] 計算結果', {
					currentDotIndex: currentDotIndex,
					prevIndex: prevIndex,
					reachablePositions: reachablePositions
				})

				goToSlide(prevIndex)
				resetAutoplay()
			}

			/**
			 */
			function startAutoplay() {
				if (autoplayInterval <= 0) {
					return
				}
				stopAutoplay()
				autoplayTimer = setInterval(function () {
					nextSlide()
				}, autoplayInterval)
			}

			/**
			 */
			function stopAutoplay() {
				if (autoplayTimer) {
					clearInterval(autoplayTimer)
					autoplayTimer = null
				}
			}

			/**
			 */
			function resetAutoplay() {
				if (autoplayInterval <= 0) {
					return
				}
				stopAutoplay()
				startAutoplay()
			}

			/**
			 */
			function handleStart(e) {
				if (isTransitioning) return

				isDragging = true
				stopAutoplay()

				const clientX = e.touches ? e.touches[0].clientX : e.clientX
				startX = clientX
				startTranslateX = translateX

				track.style.transition = 'none'

				container.style.userSelect = 'none'
				container.style.cursor = 'grabbing'
			}

			/**
			 */
			function handleMove(e) {
				if (!isDragging) return

				const clientX = e.touches ? e.touches[0].clientX : e.clientX
				currentX = clientX

				const diffX = currentX - startX

				const containerWidth = container.offsetWidth

				const diffPercent = (diffX / containerWidth) * 100

				translateX = startTranslateX + diffPercent

				const minTranslateX = calculateTranslateX(maxIndex)
				const maxTranslateX = 0

				if (translateX > maxTranslateX) {
					translateX = maxTranslateX
				} else if (translateX < minTranslateX) {
					translateX = minTranslateX
				}

				track.style.transform = 'translateX(' + translateX + '%)'
			}

			/**
			 */
			function handleEnd() {
				if (!isDragging) return

				isDragging = false
				container.style.userSelect = ''
				container.style.cursor = ''

				const diffX = currentX - startX
				const containerWidth = container.offsetWidth
				const threshold = containerWidth * 0.1

				if (Math.abs(diffX) > threshold) {
					if (diffX > 0) {
						prevSlide()
					} else {
						nextSlide()
					}
				} else {
					goToSlide(currentIndex)
				}

				startAutoplay()
			}

			if (prevButton) {
				prevButton.addEventListener('click', function (e) {
					e.preventDefault()
					prevSlide()
				})
			}

			if (nextButton) {
				nextButton.addEventListener('click', function (e) {
					e.preventDefault()
					nextSlide()
				})
			}


			container.addEventListener('mousedown', handleStart)
			document.addEventListener('mousemove', handleMove)
			document.addEventListener('mouseup', handleEnd)

			container.addEventListener('touchstart', handleStart, { passive: true })
			container.addEventListener('touchmove', handleMove, { passive: true })
			container.addEventListener('touchend', handleEnd)

			slider.addEventListener('mouseenter', function () {
				stopAutoplay()
			})

			slider.addEventListener('mouseleave', function () {
				if (!isDragging) {
					startAutoplay()
				}
			})

			slider.addEventListener('focusin', function () {
				stopAutoplay()
			})

			slider.addEventListener('focusout', function () {
				startAutoplay()
			})

			slider.addEventListener('keydown', function (e) {
				if (e.key === 'ArrowLeft') {
					e.preventDefault()
					prevSlide()
				} else if (e.key === 'ArrowRight') {
					e.preventDefault()
					nextSlide()
				}
			})

			slider.setAttribute('tabindex', '0')

			updateResponsiveSettings(true)

			isTransitioning = false
			isDragging = false
			currentIndex = 0
			translateX = calculateTranslateX(0)
			startTranslateX = translateX

			track.style.transition = 'none'
			track.style.transform = 'translateX(' + translateX + '%)'

			track.offsetHeight

			const dotsContainer = slider.querySelector('.slider-dots')
			if (dotsContainer) {
				const currentDots = dotsContainer.querySelectorAll('.slider-dot')
				if (currentDots.length > 0) {
					currentDots[0].classList.add('active')
					currentDots[0].setAttribute('aria-selected', 'true')
					for (let i = 1; i < currentDots.length; i++) {
						currentDots[i].classList.remove('active')
						currentDots[i].setAttribute('aria-selected', 'false')
					}
				}
			}

			updateButtonVisibility()

			stopAutoplay()

			setTimeout(function() {
				startAutoplay()
			}, 100)

			function handleResize() {
				if (resizeTimer) {
					clearTimeout(resizeTimer)
				}
				resizeTimer = setTimeout(function () {
					updateResponsiveSettings()
				}, 150)
			}

			window.addEventListener('resize', handleResize)
		})
	}

	/**
	 */
	function initNavigation() {
		const navToggle = document.getElementById('nav-toggle')
		const navMenu = document.getElementById('site-navigation')

		if (!navToggle || !navMenu) {
			return
		}

		/**
		 */
		function toggleNavigation() {
			const isHidden = navMenu.classList.contains('opacity-0')

			if (isHidden) {
				navMenu.classList.remove('opacity-0', 'pointer-events-none')
				navMenu.classList.add('opacity-100', 'pointer-events-auto')

				navToggle.setAttribute('aria-expanded', 'true')
			} else {
				navMenu.classList.remove('opacity-100', 'pointer-events-auto')
				navMenu.classList.add('opacity-0', 'pointer-events-none')

				navToggle.setAttribute('aria-expanded', 'false')
			}
		}

		/**
		 */
		function hideNavigation() {
			if (!navMenu.classList.contains('opacity-0')) {
				navMenu.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto')
				navMenu.classList.add('opacity-0', 'translate-y-full', 'pointer-events-none')
				navToggle.setAttribute('aria-expanded', 'false')
			}
		}

		navToggle.addEventListener('click', function (e) {
			e.preventDefault()
			toggleNavigation()
		})

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && navMenu && !navMenu.classList.contains('opacity-0')) {
				hideNavigation()
			}
		})

		document.addEventListener('click', function (e) {
			if (
				navMenu &&
				!navMenu.classList.contains('opacity-0') &&
				!navMenu.contains(e.target) &&
				!navToggle.contains(e.target)
			) {
				hideNavigation()
			}
		})
	}

	/**
	 */
	function initRelatedPostsScroll() {
		/**
		 * @returns {boolean} Return value.
		 */
		function hasRelatedPageParam() {
			const urlParams = new URLSearchParams(window.location.search)
			const relatedPage = urlParams.get('related_page')

			if (relatedPage && parseInt(relatedPage) > 0) {
				return true
			}

			return false
		}

		/**
		 */
		function scrollToRelatedPosts() {
			const relatedSection = document.getElementById('related-posts-section')

			if (!relatedSection) {
				return
			}

			const elementPosition = relatedSection.getBoundingClientRect().top

			const offsetPosition = elementPosition + window.pageYOffset

			let offset = 0

			const wpAdminBar = document.getElementById('wpadminbar')
			if (wpAdminBar) {
				offset += wpAdminBar.offsetHeight
			}

			const masthead = document.getElementById('masthead')
			if (masthead) {
				offset += masthead.offsetHeight
			}

			if (offset === 0) {
				offset = 100
			}

			window.scrollTo({
				top: offsetPosition - offset,
				behavior: 'smooth'
			})
		}

		if (!hasRelatedPageParam()) {
			return
		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', scrollToRelatedPosts)
		} else {
			scrollToRelatedPosts()
		}

		window.addEventListener('load', function () {
			setTimeout(function () {
				scrollToRelatedPosts()
			}, 100)
		})
	}

	/**
	 */
	function initCoverImageParallax() {
		const coverBlocks = document.querySelectorAll('.cover-image')

		if (coverBlocks.length === 0) {
			return
		}

		const initialScrollY = window.pageYOffset || document.documentElement.scrollTop
		const scrollRange = window.innerHeight

		let ticking = false

		function updateCoverScale() {
			const currentScrollY = window.pageYOffset || document.documentElement.scrollTop
			const scrolled = Math.max(0, currentScrollY - initialScrollY)
			let progress = scrolled / scrollRange
			if (progress > 1) progress = 1
			const scale = 1 + 0.5 * progress

			coverBlocks.forEach(function (block) {
				const img = block.querySelector('.cover-image-image')
				if (!img) return
				img.style.transform = 'scale(' + scale + ')'
			})
			ticking = false
		}

		function onScroll() {
			if (ticking) return
			ticking = true
			requestAnimationFrame(updateCoverScale)
		}

		window.addEventListener('scroll', onScroll, { passive: true })
		updateCoverScale()
	}

	/**
	 */
	function initRelatedPostsPagination() {
		const form = document.getElementById('related-posts-page-form')
		const input = document.getElementById('related-page-input')

		if (!form || !input) {
			return
		}

		const baseUrl = form.getAttribute('action')

		if (!baseUrl) {
			return
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault()

			const page = parseInt(input.value) || 1

			const url = new URL(baseUrl, window.location.origin)

			if (page === 1) {
				url.searchParams.delete('related_page')
			} else {
				url.searchParams.set('related_page', page)
			}

			const targetUrl = url.pathname + url.search

			window.location.href = targetUrl
		})
	}

	/**
	 */
	function initYouTubePlayer() {
		const iframe = document.getElementById('youtube-main-iframe')
		const playerContainer = document.querySelector('.youtube-player')
		const listScroll = document.getElementById('youtube-list-scroll')

		if (!iframe) {
			return
		}

		const listItems = document.querySelectorAll('.youtube-list-item')

		if (listItems.length === 0) {
			return
		}

		/**
		 */
		function updateListMaxHeight() {
			if (!playerContainer || !listScroll) {
				return
			}

			const playerHeight = playerContainer.offsetHeight

			listScroll.style.maxHeight = playerHeight + 'px'
		}

		setTimeout(function () {
			updateListMaxHeight()
		}, 100)

		let resizeTimer = null
		window.addEventListener('resize', function () {
			if (resizeTimer) {
				clearTimeout(resizeTimer)
			}

			resizeTimer = setTimeout(function () {
				updateListMaxHeight()
			}, 250)
		})

		window.addEventListener('load', function () {
			setTimeout(function () {
				updateListMaxHeight()
			}, 100)
		})

		listItems.forEach(function (item) {
			item.addEventListener('click', function () {
				const videoUrl = this.getAttribute('data-video-url')

				if (!videoUrl) {
					return
				}

				iframe.src = videoUrl + '?autoplay=1'

				listItems.forEach(function (li) {
					li.classList.remove('active', 'border-rose-500')
					li.classList.add('border-transparent')
				})

				this.classList.add('active', 'border-rose-500')
				this.classList.remove('border-transparent')
			})
		})
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initPageLoader()
			initSearch()
			initNavigation()
			initContentMargin()
			initAnchorLinks()
			initContentSlider()
			initRelatedPostsScroll()
			initRelatedPostsPagination()
			initYouTubePlayer()
			initCoverImageParallax()
		})
	} else {
		initPageLoader()
		initSearch()
		initNavigation()
		initContentMargin()
		initAnchorLinks()
		initContentSlider()
		initRelatedPostsScroll()
		initRelatedPostsPagination()
		initYouTubePlayer()
		initCoverImageParallax()
	}
})()
