(() => {
  function $(id) { return document.getElementById(id); }

  function currentLayout() {
    const checked = document.querySelector('input[name="tp-sb-layout"]:checked');
    return checked ? checked.value : 'default';
  }

  // Every flag defaults to true in the plugin itself, so we only print
  // an attribute when the user turned it OFF — keeps the output shortcode short.
  function offAttr(name, isOn) {
    return isOn ? '' : ` ${name}="false"`;
  }

  function buildShortcode() {
    const dept = $('tp-sb-department').value;
    const layout = currentLayout();
    const social = $('tp-sb-social').checked;
    const button = $('tp-sb-button').checked;
    const modal = $('tp-sb-modal').checked;

    let sc = `[team_professionals department="${dept}"`;
    if (layout !== 'default') sc += ` layout="${layout}"`;
    sc += offAttr('social_links', social);
    sc += offAttr('button', button);
    sc += offAttr('modal', modal);
    sc += ']';

    $('tp-sb-output').value = sc;
  }

  document.addEventListener('DOMContentLoaded', () => {
    const output = $('tp-sb-output');
    if (!output) return; // not on the builder screen

    ['tp-sb-department', 'tp-sb-social', 'tp-sb-button', 'tp-sb-modal'].forEach((id) => {
      $(id).addEventListener('change', buildShortcode);
    });

    document.querySelectorAll('input[name="tp-sb-layout"]').forEach((el) => {
      el.addEventListener('change', buildShortcode);
    });

    $('tp-sb-copy').addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(output.value);
      } catch {
        output.removeAttribute('readonly');
        output.select();
        document.execCommand('copy');
        output.setAttribute('readonly', 'readonly');
      }
      const note = $('tp-sb-copied');
      note.style.display = 'inline';
      setTimeout(() => { note.style.display = 'none'; }, 1500);
    });

    buildShortcode();
  });
})();
