<?php include(__DIR__ . '/inc/header.php'); ?>

<!--
Hey developer, like Fusio our complete website is also open source. If you find any errors or you want to improve
specific parts feel free to simply create a PR at this repository. If you want to see the Fusio repository s.
https://github.com/apioo/fusio
-->

<section class="container mx-auto px-6 pt-32 pb-20 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-16">
        <div class="lg:w-1/2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/20 mb-8">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                </span>
                <a href="<?php echo $router->getAbsolutePath([\Chriskapp\Blog\Controller\Index::class, 'show']); ?>" class="text-xs font-bold text-orange-500 uppercase tracking-widest">New: Fusio 7.3 released</a>
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-white mb-6 leading-[0.9] tracking-tighter">
                API Management <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-red-500">Platform</span>
            </h1>
            <p class="text-xl text-slate-200 mb-6 max-w-xl leading-relaxed">
                Open source. Built for humans and AI agents.
            </p>
            <ul class="mb-10 space-y-2 text-slate-300">
                <li class="flex items-center gap-3"><span class="text-orange-500 font-black">&#10003;</span> Self-hosted, open source and free (Apache 2.0)</li>
                <li class="flex items-center gap-3"><span class="text-orange-500 font-black">&#10003;</span> Works with any MCP capable agent</li>
                <li class="flex items-center gap-3"><span class="text-orange-500 font-black">&#10003;</span> Auth, docs, SDKs and monitoring included</li>
            </ul>
            <div class="flex flex-wrap gap-5 items-center text-center sm:text-left">
                <a href="<?php echo $router->getAbsolutePath([\App\Controller\Demo::class, 'show']); ?>"
                   class="w-full sm:w-auto bg-orange-500 text-slate-950 px-8 py-4 rounded-full font-bold hover:bg-orange-400 shadow-2xl transition-all inline-block text-center">
                    Try Live Demo
                </a>
                <a href="https://docs.fusio-project.org/docs/installation" class="w-full sm:w-auto bg-white/5 backdrop-blur-md border border-white/10 text-white px-8 py-4 rounded-full font-bold hover:bg-white/10 transition-all">
                    Get Started
                </a>
                <a href="https://mailchi.mp/948c47451634/fusio" class="text-slate-400 hover:text-white font-semibold transition-colors">
                    Get Updates &rarr;
                </a>
            </div>
        </div>
        <div class="lg:w-1/2 relative">
            <div class="absolute -inset-10 bg-orange-600/20 blur-[120px] rounded-full opacity-40 animate-pulse"></div>
            <div class="relative z-10 animate-float bg-slate-900 border border-white/10 p-1.5 rounded-2xl shadow-[0_30px_60px_rgba(0,0,0,0.6)]">
                <div class="flex items-center gap-1.5 mb-2 px-3 pt-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-red-500/50"></div>
                    <div class="w-2.5 h-2.5 rounded-full bg-yellow-500/50"></div>
                    <div class="w-2.5 h-2.5 rounded-full bg-green-500/50"></div>
                    <span class="ml-3 text-[11px] font-mono text-slate-500">agent &rarr; fusio /mcp</span>
                </div>
                <div class="bg-slate-950 rounded-lg p-5 font-mono text-[13px] leading-relaxed space-y-3">
                    <p class="text-slate-500"><span class="text-orange-400">you</span> &gt; Build me an API to manage my customers from my Postgres database</p>
                    <p class="text-emerald-400">&#10003; <span class="text-slate-300">backend_connection_create</span> <span class="text-slate-500">&rarr; Postgres "crm"</span></p>
                    <p class="text-emerald-400">&#10003; <span class="text-slate-300">backend_schema_create</span> <span class="text-slate-500">&rarr; Customer, Customer_Collection</span></p>
                    <p class="text-emerald-400">&#10003; <span class="text-slate-300">backend_action_create</span> <span class="text-slate-500">&rarr; SQL Select / Insert / Update</span></p>
                    <p class="text-emerald-400">&#10003; <span class="text-slate-300">backend_operation_create</span> <span class="text-slate-500">&rarr; GET, POST /customers</span></p>
                    <p class="text-slate-300">Your API is live at <span class="text-orange-400">/customers</span>, documented, secured and ready for SDK generation.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-950 py-24 px-6 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tighter">
                The agent drafts. <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-rose-500">You stay in control.</span>
            </h2>
            <p class="text-slate-400 max-w-2xl mx-auto text-lg">
                Connect any MCP capable agent to Fusio and describe the API you need. Everything it creates lands in the same backend you use by hand,
                so you can review, change and version it.
            </p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="p-8 rounded-3xl bg-gradient-to-br from-orange-500/10 to-slate-900/60 border border-orange-500/20">
                <div class="text-xs font-black uppercase tracking-widest text-orange-400 mb-3">1. Describe</div>
                <h3 class="text-xl font-bold text-white mb-3">Tell an agent what you need</h3>
                <p class="text-slate-400 mb-4">Point Claude, ChatGPT, Cursor or any MCP client to your Fusio instance, through the <code class="text-orange-300">/mcp</code> endpoint or the <code class="text-orange-300">mcp</code> CLI command. It gets built-in instructions and tools to create:</p>
                <ul class="space-y-2 text-slate-300 text-sm">
                    <li><b class="text-white">Connections</b> to SQL, HTTP and other services</li>
                    <li><b class="text-white">Actions</b> with custom endpoint logic</li>
                    <li><b class="text-white">Operations</b>, the actual HTTP endpoints</li>
                </ul>
            </div>
            <div class="p-8 rounded-3xl bg-gradient-to-br from-blue-500/10 to-slate-900/60 border border-blue-500/20">
                <div class="text-xs font-black uppercase tracking-widest text-blue-400 mb-3">2. Review</div>
                <h3 class="text-xl font-bold text-white mb-3">Check it in the backend</h3>
                <p class="text-slate-400 mb-4">Every action is validated before it is saved, and everything is visible in visual designers. Prefer to build it yourself? Do it all by hand, the result is identical.</p>
                <ul class="space-y-2 text-slate-300 text-sm">
                    <li><b class="text-white">Backend UI</b> with action, schema and operation designers</li>
                    <li><b class="text-white">CLI</b> with <code class="text-blue-300">deploy</code> and <code class="text-blue-300">snapshot</code> for Git</li>
                    <li><b class="text-white">Marketplace</b> with ready-made actions</li>
                </ul>
            </div>
            <div class="p-8 rounded-3xl bg-gradient-to-br from-emerald-500/10 to-slate-900/60 border border-emerald-500/20">
                <div class="text-xs font-black uppercase tracking-widest text-emerald-400 mb-3">3. Ship</div>
                <h3 class="text-xl font-bold text-white mb-3">Fusio handles the rest</h3>
                <p class="text-slate-400 mb-4">Authentication, scopes, rate limits, docs and SDKs are part of the platform, so they never depend on what the agent remembered to build.</p>
                <ul class="space-y-2 text-slate-300 text-sm">
                    <li><b class="text-white">OAuth2</b> and fine-grained scopes</li>
                    <li><b class="text-white">OpenAPI</b> spec and developer portal</li>
                    <li><b class="text-white">Logs</b> for requests and action messages</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-24 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tighter">
                What do you want to <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-red-500">build?</span>
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-8 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <h3 class="text-white font-bold text-xl mb-2">Turn your database into a REST API</h3>
                <p class="text-slate-400">Connect MySQL, PostgreSQL or SQL Server and expose tables as documented, secured endpoints without writing a backend. Adapters add NoSQL stores like MongoDB.</p>
            </div>
            <div class="p-8 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <h3 class="text-white font-bold text-xl mb-2">Put an API gateway in front of your services</h3>
                <p class="text-slate-400">Proxy microservices and legacy systems, add authentication, rate limiting and request validation in one place.</p>
            </div>
            <div class="p-8 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <h3 class="text-white font-bold text-xl mb-2">Give agents safe access to your data</h3>
                <p class="text-slate-400">Every operation is an MCP tool, and every call is checked against the scopes of the token. Agents can only do what you allow.</p>
            </div>
            <div class="p-8 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <h3 class="text-white font-bold text-xl mb-2">Launch and monetize an API product</h3>
                <p class="text-slate-400">Offer a developer portal with self-service registration, plans, quotas and generated SDKs for your customers.</p>
            </div>
        </div>
        <p class="text-center text-slate-400 mt-10">
            Evaluating options? See how Fusio compares to
            <a href="<?php echo $router->getAbsolutePath([\App\Controller\Comparison::class, 'show']); ?>" class="text-orange-400 hover:text-orange-300 font-semibold">Kong, Tyk, WSO2 and others &rarr;</a>
        </p>
    </div>
</section>

<section class="py-24 px-6 relative">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tighter">
                From idea to <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-red-500">live API</span> in four steps
            </h2>
            <p class="text-slate-400 max-w-2xl mx-auto text-lg">The same building blocks, whether an agent or you assemble them.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="relative p-6 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <div class="text-5xl font-black text-orange-500/20 absolute top-4 right-5">1</div>
                <h3 class="text-white font-bold text-lg mb-2">Connect</h3>
                <p class="text-slate-400 text-sm">Add a <b class="text-slate-200">connection</b> to your data or service: SQL, HTTP, Redis, queues and more. Extra adapters add MongoDB or Elasticsearch.</p>
            </div>
            <div class="relative p-6 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <div class="text-5xl font-black text-orange-500/20 absolute top-4 right-5">2</div>
                <h3 class="text-white font-bold text-lg mb-2">Define logic</h3>
                <p class="text-slate-400 text-sm">Create an <b class="text-slate-200">action</b>: select data from a table, proxy an HTTP request, or run custom code in PHP, JavaScript or Python.</p>
            </div>
            <div class="relative p-6 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <div class="text-5xl font-black text-orange-500/20 absolute top-4 right-5">3</div>
                <h3 class="text-white font-bold text-lg mb-2">Publish</h3>
                <p class="text-slate-400 text-sm">Expose it as an <b class="text-slate-200">operation</b>, a real HTTP endpoint with a typed schema, scopes, rate limits and stability levels.</p>
            </div>
            <div class="relative p-6 rounded-2xl bg-slate-900/60 border border-white/5 hover:border-orange-500/40 transition-all">
                <div class="text-5xl font-black text-orange-500/20 absolute top-4 right-5">4</div>
                <h3 class="text-white font-bold text-lg mb-2">Share</h3>
                <p class="text-slate-400 text-sm">Developers get an <b class="text-slate-200">OpenAPI spec</b>, a developer portal and generated SDKs. Agents get MCP tools.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-950 py-24 px-6 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-6 tracking-tighter">
                Everything you need to <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-rose-500">run APIs</span>
            </h2>
            <p class="text-slate-400 max-w-2xl mx-auto text-lg">
                Fusio is a complete API management platform designed to turn your technical logic into scalable digital value.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            $features = [
                ['Agent ready (MCP)', 'Built-in MCP server and agent chat. Agents create connections, actions and operations, and background agent tasks handle bigger jobs.', 'text-orange-400', 'hover:border-orange-500/50'],
                ['Database API gateway', 'Expose SQL databases, and NoSQL stores through adapters, as REST APIs without writing a backend.', 'text-orange-400', 'hover:border-orange-500/50'],
                ['Custom API logic', 'Write endpoint logic in PHP, JavaScript or Python through workers, or use a ready-made action from the marketplace.', 'text-orange-400', 'hover:border-orange-500/50'],
                ['Authentication and scopes', 'OAuth2, access tokens and identity providers like GitHub or Google. Fine-grained scopes per operation.', 'text-blue-400', 'hover:border-blue-500/50'],
                ['Developer portal', 'Self-service registration, API docs, SDKs, apps and access tokens for your API consumers.', 'text-blue-400', 'hover:border-blue-500/50'],
                ['Monetization', 'Plans, quotas, rate limiting and subscription billing for paid APIs.', 'text-blue-400', 'hover:border-blue-500/50'],
                ['OpenAPI and SDKs', 'Automatic OpenAPI and TypeAPI specs plus client SDKs for PHP and TypeScript, more languages through SDKgen.', 'text-emerald-400', 'hover:border-emerald-500/50'],
                ['Monitoring and logs', 'Track usage, performance and errors in real time, including messages logged inside your actions.', 'text-emerald-400', 'hover:border-emerald-500/50'],
                ['Apps and forms', 'Ready-made apps: developer portal, agent chat and a form app which renders UIs for your endpoints.', 'text-emerald-400', 'hover:border-emerald-500/50'],
                ['Events and webhooks', 'Webhooks and triggers react to events in your API, cronjobs run actions on a schedule.', 'text-purple-400', 'hover:border-purple-500/50'],
                ['Config as code', 'Deploy and snapshot actions, schemas, operations and more through the CLI and keep them in Git.', 'text-purple-400', 'hover:border-purple-500/50'],
                ['Open source', 'Apache 2.0 licensed, self-hosted, no vendor lock-in. Run it with Docker or on any PHP host.', 'text-purple-400', 'hover:border-purple-500/50'],
            ];
            foreach ($features as [$title, $text, $color, $hover]): ?>
            <div class="p-6 rounded-2xl bg-slate-900/50 border border-white/5 <?php echo $hover; ?> transition-all">
                <h3 class="<?php echo $color; ?> font-bold text-lg mb-2"><?php echo $title; ?></h3>
                <p class="text-slate-400 text-sm leading-relaxed"><?php echo $text; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-16 relative max-w-5xl mx-auto">
            <div class="absolute -inset-6 bg-orange-500/10 blur-3xl rounded-full"></div>
            <div class="relative bg-slate-900 border border-white/10 p-1.5 rounded-2xl shadow-2xl">
                <img src="<?php echo $base; ?>/img/screens/backend_operation_small.png" alt="Fusio backend operation designer" class="w-full h-auto rounded-lg" loading="lazy" />
            </div>
        </div>
    </div>
</section>

<section class="relative py-28 overflow-hidden">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-orange-500/10 blur-[120px] -z-10"></div>
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto text-center">
            <blockquote class="text-3xl md:text-5xl font-bold text-white leading-tight mb-10 tracking-tight italic">
                "Fusio turns business logic into <span class="text-orange-500">universal capabilities</span> for the web, mobile, and AI agents."
            </blockquote>
            <div class="text-lg font-bold text-white">Christoph Kappestein</div>
            <div class="text-sm text-slate-500 uppercase tracking-widest font-medium">Developer of Fusio</div>
        </div>
    </div>
</section>

<section class="bg-slate-950 py-24 relative overflow-hidden">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-orange-500/5 via-transparent to-transparent blur-3xl pointer-events-none"></div>
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">See Fusio in <span class="text-orange-500">Action.</span></h2>
            <p class="text-slate-400 text-lg">
                Watch how to build a production-ready API from scratch, generate SDKs, and integrate with AI agents.
            </p>
        </div>
        <div class="max-w-5xl mx-auto relative group">
            <div class="absolute -inset-4 bg-orange-500/20 rounded-[2.5rem] blur-2xl opacity-0 group-hover:opacity-100 transition duration-700 pointer-events-none"></div>
            <div class="relative bg-slate-900 border border-white/10 p-2 rounded-[2rem] shadow-2xl overflow-hidden">
                <div class="aspect-video rounded-[1.5rem] overflow-hidden bg-black">
                    <iframe
                            class="w-full h-full"
                            src="https://www.youtube.com/embed/U7QYGKknw_Q"
                            title="Fusio Introduction Video"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                <div class="text-center">
                    <span class="block text-white font-bold">15 Min</span>
                    <span class="text-xs text-slate-400 uppercase tracking-widest">Full Walkthrough</span>
                </div>
                <div class="text-center">
                    <span class="block text-white font-bold">Agent Integration</span>
                    <span class="text-xs text-slate-400 uppercase tracking-widest">Live Demo</span>
                </div>
                <div class="text-center">
                    <span class="block text-white font-bold">HTTP Proxy</span>
                    <span class="text-xs text-slate-400 uppercase tracking-widest">Action</span>
                </div>
                <div class="text-center">
                    <span class="block text-white font-bold">Worker</span>
                    <span class="text-xs text-slate-400 uppercase tracking-widest">Custom Logic</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 px-6">
    <div class="max-w-4xl mx-auto text-center p-12 rounded-3xl bg-gradient-to-br from-orange-500/15 to-slate-900/60 border border-orange-500/20">
        <h2 class="text-3xl md:text-5xl font-black text-white mb-4 tracking-tighter">Ready to build your API?</h2>
        <p class="text-slate-300 text-lg mb-8">Start Fusio with Docker in minutes, then connect your favorite agent or open the backend.</p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="https://docs.fusio-project.org/docs/installation" class="bg-orange-500 text-slate-950 px-8 py-4 rounded-full font-bold hover:bg-orange-400 transition-all">Install Fusio</a>
            <a href="<?php echo $router->getAbsolutePath([\App\Controller\Demo::class, 'show']); ?>" class="bg-white/5 border border-white/10 text-white px-8 py-4 rounded-full font-bold hover:bg-white/10 transition-all">Try Live Demo</a>
            <a href="https://github.com/apioo/fusio" class="bg-white/5 border border-white/10 text-white px-8 py-4 rounded-full font-bold hover:bg-white/10 transition-all">Star on GitHub</a>
        </div>
    </div>
</section>

<section class="py-24 border-t border-white/5 bg-slate-950/20">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <a href="https://youtube.com/@FusioAPI" target="_blank" class="group relative p-8 rounded-3xl bg-slate-900/40 border border-white/5 hover:border-red-500/30 transition-all duration-500 overflow-hidden">
                <div class="relative z-10">
                    <div class="w-16 h-16 mb-6 rounded-2xl bg-slate-950/50 border border-white/5 p-3 flex items-center justify-center group-hover:scale-110 group-hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo $base; ?>/img/youtube-64.png" alt="YouTube" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all">
                    </div>
                    <span class="block text-[10px] font-black text-slate-500 uppercase tracking-widest group-hover:text-white transition-colors">YouTube</span>
                    <span class="block text-[9px] font-mono text-slate-700 mt-1 uppercase">@FusioAPI</span>
                </div>
            </a>
            <a href="https://github.com/apioo/fusio" target="_blank" class="group relative p-8 rounded-3xl bg-slate-900/40 border border-white/5 hover:border-white/20 transition-all duration-500 overflow-hidden">
                <div class="relative z-10">
                    <div class="w-16 h-16 mb-6 rounded-2xl bg-slate-950/50 border border-white/5 p-3 flex items-center justify-center group-hover:scale-110 group-hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo $base; ?>/img/github-64.png" alt="GitHub" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all">
                    </div>
                    <span class="block text-[10px] font-black text-slate-500 uppercase tracking-widest group-hover:text-white transition-colors">GitHub</span>
                    <span class="block text-[9px] font-mono text-slate-700 mt-1 uppercase">apioo/fusio</span>
                </div>
            </a>
            <a href="https://twitter.com/FusioAPI" target="_blank" class="group relative p-8 rounded-3xl bg-slate-900/40 border border-white/5 hover:border-sky-400/30 transition-all duration-500 overflow-hidden">
                <div class="relative z-10">
                    <div class="w-16 h-16 mb-6 rounded-2xl bg-slate-950/50 border border-white/5 p-3 flex items-center justify-center group-hover:scale-110 group-hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo $base; ?>/img/twitter-64.png" alt="Twitter" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all">
                    </div>
                    <span class="block text-[10px] font-black text-slate-500 uppercase tracking-widest group-hover:text-white transition-colors">Twitter</span>
                    <span class="block text-[9px] font-mono text-slate-700 mt-1 uppercase">@FusioAPI</span>
                </div>
            </a>
            <a href="https://bsky.app/profile/fusioapi.bsky.social" target="_blank" class="group relative p-8 rounded-3xl bg-slate-900/40 border border-white/5 hover:border-blue-500/30 transition-all duration-500 overflow-hidden">
                <div class="relative z-10">
                    <div class="w-16 h-16 mb-6 rounded-2xl bg-slate-950/50 border border-white/5 p-3 flex items-center justify-center group-hover:scale-110 group-hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo $base; ?>/img/bluesky-64.png" alt="BlueSky" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all">
                    </div>
                    <span class="block text-[10px] font-black text-slate-500 uppercase tracking-widest group-hover:text-white transition-colors">BlueSky</span>
                    <span class="block text-[9px] font-mono text-slate-700 mt-1 uppercase">fusioapi.bsky</span>
                </div>
            </a>
            <a href="https://fosstodon.org/@fusio" target="_blank" class="group relative p-8 rounded-3xl bg-slate-900/40 border border-white/5 hover:border-indigo-400/30 transition-all duration-500 overflow-hidden">
                <div class="relative z-10">
                    <div class="w-16 h-16 mb-6 rounded-2xl bg-slate-950/50 border border-white/5 p-3 flex items-center justify-center group-hover:scale-110 group-hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo $base; ?>/img/mastodon-64.png" alt="Fosstodon" class="w-full h-full object-contain filter grayscale group-hover:grayscale-0 transition-all">
                    </div>
                    <span class="block text-[10px] font-black text-slate-500 uppercase tracking-widest group-hover:text-white transition-colors">Fosstodon</span>
                    <span class="block text-[9px] font-mono text-slate-700 mt-1 uppercase">@fusio</span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="border-t border-white/5 bg-slate-950/40 py-6 group">
    <div class="container mx-auto px-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3 px-3 py-1.5 rounded-md bg-white/[0.03] border border-white/5">
                    <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">SHA1</span>
                    <code class="text-[11px] font-mono font-bold text-slate-400">
                        <?php echo sha1_file(__FILE__); ?>
                    </code>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <a href="https://github.com/apioo/fusio-website/blob/main/resources/template/<?php echo pathinfo(__FILE__, PATHINFO_BASENAME); ?>"
                   class="group/link flex items-center gap-2 text-[10px] font-black text-slate-500 hover:text-orange-500 transition-colors uppercase tracking-widest">
                    <svg class="w-3.5 h-3.5 opacity-50 group-hover/link:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Improve this page
                </a>
                <div class="hidden sm:block w-1 h-1 rounded-full bg-white/10"></div>
                <a href="https://github.com/apioo/fusio/issues"
                   class="text-[10px] font-black text-slate-600 hover:text-white transition-colors uppercase tracking-widest">
                    Report Issue
                </a>
            </div>
        </div>
    </div>
</section>

<?php include(__DIR__ . '/inc/footer.php'); ?>
