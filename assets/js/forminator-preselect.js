/**
 * Preselect the department dropdown in the Forminator contact form
 * based on the page the visitor is on. No jQuery required.
 */
;(function () {
  'use strict'

  // Page path -> dropdown option VALUE (not the label).
  // A path also covers its subpages; the longest match wins,
  // so '/events/weddings/' can override '/events/'.
  var departmentByPage = {
    '/learn/field-trips/': 'Field-Trips',
    '/visit/accessibility/': 'Accessibility',
    '/events/community-engagement/': 'Community-Engagement',
    '/visit/': 'Visits',
    '/visit/professional-photography/': 'Photography',
    '/reserve-the-gardens/': 'reserve-the-gardens',
    '/support/sponsorship/': 'Sponsorship-Opportunities',
    '/support/volunteer-opportunities/': 'Volunteer',
    '/media-enquiries/': 'Media-Enquiries',
  }

  var FIELD_NAME = 'select-1' // the dropdown's field ID in Forminator

  // Work out which department this page maps to.
  var path = window.location.pathname
  var match = ''
  Object.keys(departmentByPage).forEach(function (p) {
    if (path.indexOf(p) === 0 && p.length > match.length) match = p
  })
  if (!match) return

  var value = departmentByPage[match]
  var selector = '.forminator-custom-form select[name="' + FIELD_NAME + '"]'

  // Returns true once every matching dropdown on the page has been handled.
  function preselect() {
    var selects = document.querySelectorAll(selector)
    if (!selects.length) return false

    selects.forEach(function (select) {
      // Leave it alone if a choice is already made or the option doesn't exist.
      if (select.value || select.dataset.wbgPreselected) return
      var hasOption = Array.prototype.some.call(select.options, function (o) {
        return o.value === value
      })
      if (!hasOption) return

      select.value = value
      select.dataset.wbgPreselected = 'true'
      // A bubbling native 'change' event updates Forminator's styled dropdown
      // and runs any conditional logic tied to this field.
      select.dispatchEvent(new Event('change', { bubbles: true }))
    })
    return true
  }

  function init() {
    if (preselect()) return

    // The form isn't on the page yet (e.g. loaded via AJAX): watch for it,
    // and give up after 10 seconds so the observer doesn't run forever.
    var observer = new MutationObserver(function () {
      if (preselect()) observer.disconnect()
    })
    observer.observe(document.body, { childList: true, subtree: true })
    setTimeout(function () {
      observer.disconnect()
    }, 10000)
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init)
  } else {
    init()
  }
})()
