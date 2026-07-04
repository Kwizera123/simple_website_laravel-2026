<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Post Portal</title>
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
  <script src="{{ asset('js/portal.js') }}" defer></script>

<body>

  <header>
    <div class="logo-area">
      <span>🌐</span> Student Portal
    </div>
    <form method="GET">
      <input type="text" class="search-bar" name="search" placeholder="Quick search posts...">

    </form>
    <div>
      <button class="btn btn-outline" onclick="alert('Triggering sign-in configuration...')">Sign In</button>
      <button class="btn" onclick="alert('Triggering structural registration workflow...')">Get Started</button>
    </div>
  </header>
  <hr>

  <div class="layout-wrapper">

    <aside class="left-sidebar">
      <nav>
        <ul class="nav-list">
          <li class="nav-item active"><a href="{{ route('dashboard.index') }}"
              onclick="navigateTo(this, 'Home View Content')"><span>🏠</span>
              Home
              Dashboard</a></li>
          <li class="nav-item"><a onclick="navigateTo(this, 'Analytics Performance Metrics')"><span>📈</span> Data
              Analytics</a></li>
          <li class="nav-item"><a onclick="navigateTo(this, 'System Core Configurations')"><span>⚙️</span> Control
              Settings</a></li>
          <li class="nav-item"><a onclick="navigateTo(this, 'User Account Security Parameters')"><span>👤</span> User
              Profiles</a></li>
          <li class="nav-item"><a onclick="navigateTo(this, 'Internal Messaging Network')"><span>✉️</span> Inbox
              Matrix</a></li>
        </ul>
      </nav>
    </aside>


    @yield('content')


    <aside class="right-sidebar">
      <div class="widget">
        <h3>Live Status Platform</h3>
        <p style="font-size: 14px; line-height: 1.4;">All systems functioning at nominal peak efficiency.</p>
        <div
          style="margin-top: 12px; font-size: 12px; color: #2ecc71; font-weight: bold; display: flex; align-items: center; gap: 6px;">
          <span style="width: 8px; height: 8px; background: #2ecc71; border-radius: 50%; display: inline-block;"></span>
          Operational
        </div>
      </div>

      <div class="widget">
        <h3>Recent Notifications</h3>
        <ul style="list-style: none; font-size: 13px; color: var(--text-muted);">
          <li style="padding: 6px 0; border-bottom: 1px dashed var(--border-subtle);">✓ Security keys audited</li>
          <li style="padding: 6px 0; border-bottom: 1px dashed var(--border-subtle);">⚡ Latency reduced by 14%</li>
          <li style="padding: 6px 0;">🔧 System deployment verified</li>
        </ul>
      </div>
    </aside>

  </div>

  <hr>
  <footer class="welcome-heros">
    <p> &copy; 2026 Admin MyWebsite.</p>
  </footer>

</body>

</html>