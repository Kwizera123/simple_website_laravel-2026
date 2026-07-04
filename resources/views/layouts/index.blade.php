<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modern Responsive</title>
  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
  <script src="{{ asset('js/index.js') }}" defer></script>

</head>

<body>

  <header>
    <a class="logo-area" onclick="location.reload()">
      🌐 <span>Student Portal</span>
    </a>

    <div class="search-container">
      <form method="GET">
        <input type="text" name="search" class="search-bar" id="siteSearch"
          placeholder="Search courses, users, or post..." onkeyup="handleSearch(event)">
      </form>
    </div>

    <nav class="top-navbar">
      <ul class="top-nav-links" id="topNavMenu">
        <li class="nav-link-item active">
          <a href="{{ '/' }}" onclick="activateTopLink(this)">Home</a>
        </li>
        <li class="nav-link-item"><a onclick="activateTopLink(this)">Courses</a></li>
        <li class="nav-link-item"><a onclick="activateTopLink(this)">Services</a></li>
        <li class="nav-link-item">
          <a href="{{ ('../about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}"
            onclick="activateTopLink(this)">About</a>
        </li>
        <li class="nav-link-item">
          <a href="{{ ('../contact') }}" onclick="activateTopLink(this)">Contact</a>
        </li>
      </ul>
      <div class="top-nav-actions">
        <button class="btn" style="padding: 8px 16px;"
          onclick="alert('Action resolved via brand color #2C5EAD.')">Console</button>
      </div>
    </nav>
  </header>

  <div class="layout-wrapper">

    <aside class="left-sidebar">
      <div class="sidebar-title">Management Links</div>
      <ul class="left-nav-list">
        <li class="left-nav-item active"><a
            onclick="updateWorkspaceView(this, 'Overview Summary Engine')"><span>📊</span> Overview Matrix</a></li>
        <li class="left-nav-item"><a
            onclick="updateWorkspaceView(this, 'Active Student Database Record Ledger')"><span>👥</span> Student
            CRUD</a></li>
        <li class="left-nav-item"><a onclick="updateWorkspaceView(this, 'Course Portfolio System')"><span>📚</span>
            Courses System</a></li>
        <li class="left-nav-item"><a
            onclick="updateWorkspaceView(this, 'System Core Webhook Environment')"><span>🔑</span> API Access Keys</a>
        </li>
      </ul>
    </aside>

    @yield('content')





    <aside class="right-sidebar">
      <div class="widget-box">
        <h3>System Telemetry</h3>
        <p style="font-size: 14px; line-height: 1.4; color: var(--text-dark);">Caching layers and engine pipelines
          optimizing efficiently.</p>
        <div
          style="margin-top: 14px; font-size: 13px; color: #2ecc71; font-weight: bold; display: flex; align-items: center; gap: 8px;">
          <span style="width: 8px; height: 8px; background: #2ecc71; border-radius: 50%; display: inline-block;"></span>
          Nodes Running
        </div>
      </div>

      <div class="widget-box">
        <h3>Platform Alerts</h3>
        <ul style="list-style: none; font-size: 13px; color: var(--text-muted); line-height: 1.8;">
          <li style="border-bottom: 1px dashed var(--border-subtle); padding: 4px 0;">• Navigation states initialized
          </li>
          <li style="border-bottom: 1px dashed var(--border-subtle); padding: 4px 0;">• Layout assets processed safely
          </li>
          <li style="padding: 4px 0;">• Base views parsed cleanly</li>
        </ul>
      </div>
    </aside>

  </div>

  <footer>
    <div>
      &copy; 2026 Students Portal. Platform engine fully optimized.
    </div>
    <div>
      <a href="#terms">Terms of Service</a>
      <a href="#privacy">Privacy Protocol</a>
      <a href="#support">Technical Support Desk</a>
    </div>
  </footer>

</body>

</html>