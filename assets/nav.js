// Navigation reflects the server session. Authorization is enforced in PHP.
fetch('session.php', { credentials: 'same-origin', cache: 'no-store' })
    .then(response => { if (!response.ok) throw new Error('Session unavailable'); return response.json(); })
    .then(({ user }) => {
        const nav = document.getElementById('navLinks');
        if (!nav) return;
        nav.replaceChildren();
        const links = [['Home', 'index.html'], ['Events', 'Events.php']];
        if (user?.role === 'admin') links.push(['Admin', 'Admin.php']);
        links.push(user ? ['Logout', 'logout.php'] : ['Login', 'login-new.php']);
        for (const [label, href] of links) {
            const item = document.createElement('li');
            item.className = 'nav-item';
            const link = document.createElement('a');
            link.className = 'nav-link';
            link.href = href;
            link.textContent = label;
            item.append(link);
            nav.append(item);
        }
    }).catch(() => { /* Keep ordinary navigation links if the session is unavailable. */ });
