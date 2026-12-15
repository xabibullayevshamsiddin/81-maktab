(() => {
  const storageKey = 'site-theme';
  const savedTheme = localStorage.getItem(storageKey);
  const systemPrefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  const theme = savedTheme === 'dark' || savedTheme === 'light'
    ? savedTheme
    : (systemPrefersDark ? 'dark' : 'light');

  const syncSiteColorScheme = (activeTheme) => {
    const isDark = activeTheme === 'dark';
    const scheme = isDark ? 'only dark' : 'only light';
    document.documentElement.style.colorScheme = scheme;
    if (document.body) {
      document.body.style.colorScheme = scheme;
    }

    const colorSchemeMeta = document.querySelector('meta[name="color-scheme"]');
    if (colorSchemeMeta) {
      colorSchemeMeta.setAttribute('content', scheme);
    }

    const supportedMeta = document.querySelector('meta[name="supported-color-schemes"]');
    if (supportedMeta) {
      supportedMeta.setAttribute('content', scheme);
    }

    const themeColorMeta = document.querySelector('meta[name="theme-color"]');
    if (themeColorMeta) {
      themeColorMeta.setAttribute('content', isDark ? '#07111f' : '#4f46e5');
    }
  };

  window.syncSiteColorScheme = syncSiteColorScheme;
  document.documentElement.setAttribute('data-theme', theme);
  syncSiteColorScheme(theme);
  document.addEventListener('DOMContentLoaded', () => {
    document.body.setAttribute('data-theme', theme);
    syncSiteColorScheme(document.documentElement.getAttribute('data-theme') || theme);
  });

  window.loadDonorFont = function(fontName) {
    if (!fontName) return;
    var fontMap = {
      'orbitron': 'Orbitron:wght@700;800;900',
      'caveat': 'Caveat:wght@700',
      'press-start': 'Press+Start+2P',
      'pacifico': 'Pacifico',
      'righteous': 'Righteous',
      'bungee': 'Bungee',
      'permanent-marker': 'Permanent+Marker'
    };
    var param = fontMap[fontName];
    if (!param) return;
    var id = 'font-donor-' + fontName;
    if (!document.getElementById(id)) {
      var link = document.createElement('link');
      link.id = id;
      link.rel = 'stylesheet';
      link.href = 'https://fonts.googleapis.com/css2?family=' + param + '&display=swap';
      document.head.appendChild(link);
    }
  };
})();
