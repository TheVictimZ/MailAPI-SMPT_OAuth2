<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation - <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
    <style>
        .code-block { font-family: 'JetBrains Mono', monospace; }
        .endpoint { scroll-margin-top: 80px; }
    </style>
</head>
<body class="bg-dark-950 text-dark-100">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-dark-900/95 backdrop-blur-lg border-b border-dark-700/50">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="<?= base_url('docs') ?>" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white"><?= APP_NAME ?> <span class="text-primary-400">API</span></span>
                </a>
                
                <nav class="hidden md:flex items-center gap-6">
                    <a href="#overview" class="text-dark-300 hover:text-white transition-colors">Overview</a>
                    <a href="#authentication" class="text-dark-300 hover:text-white transition-colors">Authentication</a>
                    <a href="#endpoints" class="text-dark-300 hover:text-white transition-colors">Endpoints</a>
                    <a href="#errors" class="text-dark-300 hover:text-white transition-colors">Errors</a>
                </nav>

                <div class="flex items-center gap-3">
                    <?php if (auth()): ?>
                        <a href="<?= base_url('api-keys') ?>" class="btn btn-sm btn-primary">Get API Key</a>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-sm btn-secondary">Dashboard</a>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-sm btn-primary">Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 lg:px-8 py-12">
        <div class="grid lg:grid-cols-[280px_1fr] gap-12">
            <!-- Sidebar -->
            <aside class="hidden lg:block">
                <nav class="sticky top-24 space-y-6">
                    <div>
                        <h4 class="text-xs font-semibold text-dark-500 uppercase tracking-wider mb-3">Getting Started</h4>
                        <ul class="space-y-2">
                            <li><a href="#overview" class="text-dark-400 hover:text-white transition-colors">Overview</a></li>
                            <li><a href="#base-url" class="text-dark-400 hover:text-white transition-colors">Base URL</a></li>
                            <li><a href="#authentication" class="text-dark-400 hover:text-white transition-colors">Authentication</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-xs font-semibold text-dark-500 uppercase tracking-wider mb-3">Endpoints</h4>
                        <ul class="space-y-2">
                            <li><a href="#send-email" class="text-dark-400 hover:text-white transition-colors">Send Email</a></li>
                            <li><a href="#bulk-send" class="text-dark-400 hover:text-white transition-colors">Bulk Send</a></li>
                            <li><a href="#check-status" class="text-dark-400 hover:text-white transition-colors">Check Status</a></li>
                            <li><a href="#list-templates" class="text-dark-400 hover:text-white transition-colors">List Templates</a></li>
                            <li><a href="#email-logs" class="text-dark-400 hover:text-white transition-colors">Email Logs</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-xs font-semibold text-dark-500 uppercase tracking-wider mb-3">Reference</h4>
                        <ul class="space-y-2">
                            <li><a href="#errors" class="text-dark-400 hover:text-white transition-colors">Error Codes</a></li>
                            <li><a href="#rate-limits" class="text-dark-400 hover:text-white transition-colors">Rate Limits</a></li>
                        </ul>
                    </div>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="max-w-3xl">
                <!-- Overview -->
                <section id="overview" class="mb-16">
                    <h1 class="text-4xl font-bold text-white mb-4">API Reference</h1>
                    <p class="text-lg text-dark-300 mb-8">
                        The <?= APP_NAME ?> API is a RESTful API that allows you to send emails programmatically using your configured mail providers.
                    </p>

                    <div class="grid sm:grid-cols-3 gap-4 mb-8">
                        <div class="card">
                            <div class="w-10 h-10 bg-green-500/10 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-white mb-1">Send Emails</h3>
                            <p class="text-dark-400 text-sm">Send transactional emails via API</p>
                        </div>
                        <div class="card">
                            <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-white mb-1">Use Templates</h3>
                            <p class="text-dark-400 text-sm">Leverage pre-built email templates</p>
                        </div>
                        <div class="card">
                            <div class="w-10 h-10 bg-purple-500/10 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-white mb-1">Track Delivery</h3>
                            <p class="text-dark-400 text-sm">Monitor email delivery status</p>
                        </div>
                    </div>
                </section>

                <!-- Base URL -->
                <section id="base-url" class="mb-16">
                    <h2 class="text-2xl font-bold text-white mb-4">Base URL</h2>
                    <p class="text-dark-300 mb-4">All API requests should be made to:</p>
                    <div class="bg-dark-800 rounded-lg p-4 code-block text-green-400">
                        <?= APP_URL ?>/api/v1
                    </div>
                </section>

                <!-- Authentication -->
                <section id="authentication" class="mb-16 endpoint">
                    <h2 class="text-2xl font-bold text-white mb-4">Authentication</h2>
                    <p class="text-dark-300 mb-6">
                        The API uses API keys to authenticate requests. You can create and manage your API keys in the <a href="<?= base_url('api-keys') ?>" class="text-primary-400 hover:text-primary-300">dashboard</a>.
                    </p>

                    <h3 class="text-lg font-semibold text-white mb-3">Using Bearer Token</h3>
                    <div class="bg-dark-800 rounded-lg overflow-hidden mb-6">
                        <div class="flex items-center justify-between px-4 py-2 bg-dark-700/50">
                            <span class="text-dark-400 text-sm">Header</span>
                        </div>
                        <pre class="p-4 code-block text-sm overflow-x-auto"><code class="text-dark-200">Authorization: Bearer <span class="text-primary-400">your-api-key</span></code></pre>
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-3">Using X-API-Key Header</h3>
                    <div class="bg-dark-800 rounded-lg overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-2 bg-dark-700/50">
                            <span class="text-dark-400 text-sm">Header</span>
                        </div>
                        <pre class="p-4 code-block text-sm overflow-x-auto"><code class="text-dark-200">X-API-Key: <span class="text-primary-400">your-api-key</span></code></pre>
                    </div>
                </section>

                <!-- Send Email -->
                <section id="send-email" class="mb-16 endpoint">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-semibold rounded">POST</span>
                        <h2 class="text-2xl font-bold text-white">Send Email</h2>
                    </div>
                    <p class="text-dark-300 mb-4">Send a single email to a recipient.</p>
                    
                    <div class="bg-dark-800 rounded-lg p-3 code-block text-sm mb-6">
                        <span class="text-green-400">POST</span> <span class="text-dark-200">/api/v1/send</span>
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-3">Request Body</h3>
                    <div class="bg-dark-800 rounded-lg overflow-hidden mb-6">
                        <div class="flex items-center justify-between px-4 py-2 bg-dark-700/50">
                            <span class="text-dark-400 text-sm">JSON</span>
                        </div>
                        <pre class="p-4 code-block text-sm overflow-x-auto"><code class="text-dark-200">{
  <span class="text-primary-400">"to"</span>: <span class="text-green-400">"recipient@example.com"</span>,
  <span class="text-primary-400">"to_name"</span>: <span class="text-green-400">"John Doe"</span>,
  <span class="text-primary-400">"subject"</span>: <span class="text-green-400">"Hello from API"</span>,
  <span class="text-primary-400">"body"</span>: <span class="text-green-400">"&lt;h1&gt;Hello!&lt;/h1&gt;&lt;p&gt;This is a test email.&lt;/p&gt;"</span>,
  <span class="text-primary-400">"template_id"</span>: <span class="text-yellow-400">1</span>,
  <span class="text-primary-400">"variables"</span>: {
    <span class="text-primary-400">"name"</span>: <span class="text-green-400">"John"</span>,
    <span class="text-primary-400">"company"</span>: <span class="text-green-400">"Acme Inc"</span>
  },
  <span class="text-primary-400">"provider_id"</span>: <span class="text-yellow-400">1</span>
}</code></pre>
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-3">Parameters</h3>
                    <div class="table-container mb-6">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Parameter</th>
                                    <th>Type</th>
                                    <th>Required</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code class="text-primary-400">to</code></td>
                                    <td>string</td>
                                    <td><span class="badge badge-danger">Yes</span></td>
                                    <td>Recipient email address</td>
                                </tr>
                                <tr>
                                    <td><code class="text-primary-400">subject</code></td>
                                    <td>string</td>
                                    <td><span class="badge badge-danger">Yes</span></td>
                                    <td>Email subject line</td>
                                </tr>
                                <tr>
                                    <td><code class="text-primary-400">body</code></td>
                                    <td>string</td>
                                    <td><span class="badge badge-danger">Yes</span></td>
                                    <td>Email body (HTML or plain text)</td>
                                </tr>
                                <tr>
                                    <td><code class="text-primary-400">to_name</code></td>
                                    <td>string</td>
                                    <td><span class="badge badge-info">No</span></td>
                                    <td>Recipient name</td>
                                </tr>
                                <tr>
                                    <td><code class="text-primary-400">template_id</code></td>
                                    <td>integer</td>
                                    <td><span class="badge badge-info">No</span></td>
                                    <td>Template ID to use</td>
                                </tr>
                                <tr>
                                    <td><code class="text-primary-400">variables</code></td>
                                    <td>object</td>
                                    <td><span class="badge badge-info">No</span></td>
                                    <td>Template variables</td>
                                </tr>
                                <tr>
                                    <td><code class="text-primary-400">provider_id</code></td>
                                    <td>integer</td>
                                    <td><span class="badge badge-info">No</span></td>
                                    <td>Mail provider ID (uses default if not specified)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-3">Response</h3>
                    <div class="bg-dark-800 rounded-lg overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-2 bg-dark-700/50">
                            <span class="text-dark-400 text-sm">200 OK</span>
                        </div>
                        <pre class="p-4 code-block text-sm overflow-x-auto"><code class="text-dark-200">{
  <span class="text-primary-400">"success"</span>: <span class="text-yellow-400">true</span>,
  <span class="text-primary-400">"message"</span>: <span class="text-green-400">"Email sent successfully"</span>,
  <span class="text-primary-400">"message_id"</span>: <span class="text-green-400">"msg_abc123def456"</span>
}</code></pre>
                    </div>
                </section>

                <!-- Bulk Send -->
                <section id="bulk-send" class="mb-16 endpoint">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-1 bg-green-500/20 text-green-400 text-xs font-semibold rounded">POST</span>
                        <h2 class="text-2xl font-bold text-white">Bulk Send</h2>
                    </div>
                    <p class="text-dark-300 mb-4">Send emails to multiple recipients at once (max 100 per request).</p>
                    
                    <div class="bg-dark-800 rounded-lg p-3 code-block text-sm mb-6">
                        <span class="text-green-400">POST</span> <span class="text-dark-200">/api/v1/bulk-send</span>
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-3">Request Body</h3>
                    <div class="bg-dark-800 rounded-lg overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-2 bg-dark-700/50">
                            <span class="text-dark-400 text-sm">JSON</span>
                        </div>
                        <pre class="p-4 code-block text-sm overflow-x-auto"><code class="text-dark-200">{
  <span class="text-primary-400">"subject"</span>: <span class="text-green-400">"Hello {{name}}"</span>,
  <span class="text-primary-400">"body"</span>: <span class="text-green-400">"&lt;p&gt;Hi {{name}}, welcome!&lt;/p&gt;"</span>,
  <span class="text-primary-400">"recipients"</span>: [
    {
      <span class="text-primary-400">"email"</span>: <span class="text-green-400">"john@example.com"</span>,
      <span class="text-primary-400">"name"</span>: <span class="text-green-400">"John"</span>,
      <span class="text-primary-400">"variables"</span>: { <span class="text-primary-400">"name"</span>: <span class="text-green-400">"John"</span> }
    },
    {
      <span class="text-primary-400">"email"</span>: <span class="text-green-400">"jane@example.com"</span>,
      <span class="text-primary-400">"name"</span>: <span class="text-green-400">"Jane"</span>,
      <span class="text-primary-400">"variables"</span>: { <span class="text-primary-400">"name"</span>: <span class="text-green-400">"Jane"</span> }
    }
  ]
}</code></pre>
                    </div>
                </section>

                <!-- Check Status -->
                <section id="check-status" class="mb-16 endpoint">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-semibold rounded">GET</span>
                        <h2 class="text-2xl font-bold text-white">Check Status</h2>
                    </div>
                    <p class="text-dark-300 mb-4">Check the delivery status of a sent email.</p>
                    
                    <div class="bg-dark-800 rounded-lg p-3 code-block text-sm mb-6">
                        <span class="text-blue-400">GET</span> <span class="text-dark-200">/api/v1/status/{id}</span>
                    </div>

                    <h3 class="text-lg font-semibold text-white mb-3">Response</h3>
                    <div class="bg-dark-800 rounded-lg overflow-hidden">
                        <pre class="p-4 code-block text-sm overflow-x-auto"><code class="text-dark-200">{
  <span class="text-primary-400">"success"</span>: <span class="text-yellow-400">true</span>,
  <span class="text-primary-400">"data"</span>: {
    <span class="text-primary-400">"id"</span>: <span class="text-yellow-400">123</span>,
    <span class="text-primary-400">"status"</span>: <span class="text-green-400">"sent"</span>,
    <span class="text-primary-400">"recipient"</span>: <span class="text-green-400">"john@example.com"</span>,
    <span class="text-primary-400">"subject"</span>: <span class="text-green-400">"Hello"</span>,
    <span class="text-primary-400">"sent_at"</span>: <span class="text-green-400">"2024-01-15T10:30:00Z"</span>
  }
}</code></pre>
                    </div>
                </section>

                <!-- List Templates -->
                <section id="list-templates" class="mb-16 endpoint">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-semibold rounded">GET</span>
                        <h2 class="text-2xl font-bold text-white">List Templates</h2>
                    </div>
                    <p class="text-dark-300 mb-4">Get all available email templates.</p>
                    
                    <div class="bg-dark-800 rounded-lg p-3 code-block text-sm mb-6">
                        <span class="text-blue-400">GET</span> <span class="text-dark-200">/api/v1/templates</span>
                    </div>
                </section>

                <!-- Email Logs -->
                <section id="email-logs" class="mb-16 endpoint">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 text-xs font-semibold rounded">GET</span>
                        <h2 class="text-2xl font-bold text-white">Email Logs</h2>
                    </div>
                    <p class="text-dark-300 mb-4">Get email sending history.</p>
                    
                    <div class="bg-dark-800 rounded-lg p-3 code-block text-sm mb-6">
                        <span class="text-blue-400">GET</span> <span class="text-dark-200">/api/v1/logs?limit=50&offset=0</span>
                    </div>
                </section>

                <!-- Errors -->
                <section id="errors" class="mb-16 endpoint">
                    <h2 class="text-2xl font-bold text-white mb-4">Error Codes</h2>
                    <p class="text-dark-300 mb-6">The API uses conventional HTTP response codes to indicate success or failure.</p>
                    
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge badge-success">200</span></td>
                                    <td>OK</td>
                                    <td>Request succeeded</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-warning">400</span></td>
                                    <td>Bad Request</td>
                                    <td>Invalid request body or parameters</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-danger">401</span></td>
                                    <td>Unauthorized</td>
                                    <td>Missing or invalid API key</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-danger">404</span></td>
                                    <td>Not Found</td>
                                    <td>Resource not found</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-warning">422</span></td>
                                    <td>Unprocessable</td>
                                    <td>Validation error</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-danger">429</span></td>
                                    <td>Too Many Requests</td>
                                    <td>Rate limit exceeded</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-danger">500</span></td>
                                    <td>Server Error</td>
                                    <td>Internal server error</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Rate Limits -->
                <section id="rate-limits" class="endpoint">
                    <h2 class="text-2xl font-bold text-white mb-4">Rate Limits</h2>
                    <p class="text-dark-300 mb-4">
                        API requests are rate limited based on your API key settings. The default limit is <strong class="text-white">1,000 requests per hour</strong>.
                    </p>
                    <div class="alert alert-info">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>When rate limited, wait for the period specified in the <code class="bg-dark-700 px-1 rounded">Retry-After</code> header.</span>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-dark-700/50 py-8 mt-16">
        <div class="container mx-auto px-4 lg:px-8 text-center text-dark-400">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
