(function () {
  'use strict';

  var btn   = document.getElementById('wpdash-refresh');
  var icon  = document.getElementById('wpdash-refresh-icon');
  var label = document.getElementById('wpdash-refresh-label');
  var lastSynced = document.getElementById('wpdash-last-synced');
  var footerSynced = document.getElementById('wpdash-footer-synced');

  if (!btn || !icon || !label) {
    return;
  }

  /**
   * Puts the refresh button into a loading state.
   */
  function setLoading(loading) {
    btn.disabled = loading;

    if (loading) {
      icon.classList.add('wpdash-spinning');
      label.textContent = 'Refreshing\u2026';
    } else {
      icon.classList.remove('wpdash-spinning');
      label.textContent = 'Refresh';
    }
  }

  /**
   * Puts the refresh button into an error state
   */
  function setError() {
    btn.disabled = false;
    icon.classList.remove('wpdash-spinning');
    label.textContent = 'Failed \u2014 retry?';

    // Restore the default label after 3 seconds
    setTimeout(function () {
      label.textContent = 'Refresh';
    }, 3000);
  }

  /**
   * Updates the "Last synced" timestamp shown in the header and footer
   */
  function updateTimestamp() {
    var now = new Date();
    var formatted = now.toLocaleString('en-US', {
      month: 'short',
      day:   'numeric',
      year:  'numeric',
      hour:  'numeric',
      minute: '2-digit',
    });

    if (lastSynced)   { lastSynced.textContent   = formatted; }
    if (footerSynced) { footerSynced.textContent = formatted; }
  }

  /**
   * Reloads the dashboard.
   */
  function refresh() {
    setLoading(true);

    try {
      updateTimestamp();
      window.location.reload();
    } catch (err) {
      console.error('[WP Dashboard] Refresh failed:', err.message);
      setError();
    }
  }

  btn.addEventListener('click', refresh);
}());
