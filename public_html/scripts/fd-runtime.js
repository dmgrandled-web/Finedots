/* FineDots runtime helpers, appended to assets/js/vendor.min.js by scripts/build-vendor.mjs. */
(function () {
  /**
   * Scroll reveal with the same start point and tween as
   *   gsap.fromTo(el, from, { ...to, scrollTrigger: { trigger, start: 'top <start*100>%' } })
   * but one IntersectionObserver for the whole page instead of one ScrollTrigger per element,
   * which measured the layout once per element while the page was loading.
   * Plays once, like ScrollTrigger's default toggleActions. Elements already scrolled past play
   * straight away, as they did before.
   */
  window.fdReveal = function (selector, triggerOf, fromVars, toVars, start) {
    var elements = gsap.utils.toArray(selector);
    if (!elements.length) return;
    var triggerFor = function (el) { return (triggerOf && triggerOf(el)) || el; };
    if (!('IntersectionObserver' in window)) {
      elements.forEach(function (el) {
        gsap.fromTo(el, fromVars, Object.assign({ scrollTrigger: { trigger: triggerFor(el), start: 'top ' + Math.round(start * 100) + '%' } }, toVars));
      });
      return;
    }
    gsap.set(elements, fromVars);
    var groups = new Map();
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting && entry.boundingClientRect.top > 0) return;
        var targets = groups.get(entry.target);
        if (!targets) return;
        groups.delete(entry.target);
        observer.unobserve(entry.target);
        targets.forEach(function (el) { gsap.to(el, Object.assign({}, toVars)); });
      });
    }, { rootMargin: '0px 0px -' + Math.round((1 - start) * 100) + '% 0px' });
    elements.forEach(function (el) {
      var trigger = triggerFor(el);
      if (!groups.has(trigger)) {
        groups.set(trigger, []);
        observer.observe(trigger);
      }
      groups.get(trigger).push(el);
    });
  };
})();
