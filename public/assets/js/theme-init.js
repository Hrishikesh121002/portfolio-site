try { document.documentElement.dataset.theme = localStorage.getItem('portfolio-theme') || 'light'; } catch (error) { document.documentElement.dataset.theme = 'light'; }
