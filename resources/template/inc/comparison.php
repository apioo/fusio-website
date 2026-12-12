<?php include(__DIR__ . '/header.php'); ?>

<?php include(__DIR__ . '/sub_header.php'); ?>

<?php
// the Fusio column is the same on every comparison page, change it here
$fusio = [
    'Type' => 'Self-hosted API management platform',
    'License' => 'Apache 2.0, one open source edition',
    'Built with' => 'PHP 8.4 or newer',
    'API styles' => 'REST, GraphQL for read operations, JSON-RPC',
    'Data sources' => 'MySQL, MariaDB, PostgreSQL, SQL Server, Oracle, HTTP services, more through adapters',
    'Custom logic' => 'Ready-made actions or code in PHP, JavaScript, Python or Java',
    'Access control' => 'OAuth2, scopes per operation and rate limits, no row or field permissions',
    'Developer portal' => 'Included developer portal app',
    'Monetization' => 'Plans and points, payments through Stripe',
    'Client SDKs' => 'PHP and TypeScript built in, more through the SDKgen service',
    'AI agents' => 'Built-in MCP server (disabled by default) and agents',
    'Hosting' => 'Self-hosted with Docker or on any PHP host',
];

$names = [
    'kong' => 'Kong',
    'tyk' => 'Tyk',
    'wso2' => 'WSO2',
    'firebase' => 'Firebase',
    'supabase' => 'Supabase',
    'appwrite' => 'Appwrite',
    'postgrest' => 'PostgREST',
    'hasura' => 'Hasura',
    'dreamfactory' => 'DreamFactory',
    'strapi' => 'Strapi',
    'ghost' => 'Ghost',
    'directus' => 'Directus',
    'symfony' => 'Symfony',
    'laravel' => 'Laravel',
    'api-platform' => 'API Platform',
];

$name = $comparison['name'];
?>

<section class="py-12 bg-slate-950/40">
    <div class="container mx-auto px-6">
        <h2 class="text-2xl font-black text-white mb-4 tracking-tighter">Fusio vs <?php echo $name; ?> in short</h2>
        <p class="text-lg text-slate-300 max-w-3xl leading-relaxed mb-12"><?php echo $comparison['summary']; ?></p>

        <h2 class="text-2xl font-black text-white mb-6 tracking-tighter">Feature comparison</h2>
        <div class="rounded-[2rem] bg-slate-900/40 border border-white/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-white/5 border-b border-white/10">
                        <th scope="col" class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest">Topic</th>
                        <th scope="col" class="p-8 text-[10px] font-black text-orange-500 uppercase tracking-widest">Fusio</th>
                        <th scope="col" class="p-8 text-[10px] font-black text-slate-300 uppercase tracking-widest"><?php echo $name; ?></th>
                    </tr>
                    </thead>
                    <tbody class="text-sm text-slate-300">
                    <?php foreach ($comparison['rows'] as $topic => $value): ?>
                    <tr class="border-b border-white/5 hover:bg-white/[0.02] transition-colors">
                        <th scope="row" class="p-8 text-xs font-bold text-white uppercase tracking-tight"><?php echo $topic; ?></th>
                        <td class="p-8"><?php echo $fusio[$topic]; ?></td>
                        <td class="p-8 text-slate-400"><?php echo $value; ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php
        $blocks = [
            'Where ' . $name . ' is stronger' => $comparison['strengths'],
            'Where Fusio is stronger' => $comparison['fusio'],
            'Choose ' . $name . ' if' => $comparison['chooseThem'],
            'Choose Fusio if' => $comparison['chooseFusio'],
        ];
        ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-16">
            <?php foreach ($blocks as $title => $items): ?>
            <div class="p-8 rounded-[2rem] bg-slate-900/20 border border-white/5">
                <h2 class="text-white font-bold mb-4 uppercase tracking-widest text-sm"><?php echo $title; ?></h2>
                <ul class="space-y-4 text-sm text-slate-400">
                    <?php foreach ($items as $item): ?>
                    <li class="flex items-start gap-3">
                        <span class="text-orange-500">&rarr;</span>
                        <?php echo $item; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="max-w-3xl mt-16">
            <h2 class="text-2xl font-black text-white mb-6 tracking-tighter">Frequently asked questions</h2>
            <?php foreach ($comparison['faq'] as $question => $answer): ?>
            <h3 class="text-white font-bold text-lg mb-2"><?php echo $question; ?></h3>
            <p class="text-slate-400 mb-6 leading-relaxed"><?php echo $answer; ?></p>
            <?php endforeach; ?>

            <h2 class="text-2xl font-black text-white mb-4 mt-16 tracking-tighter">More comparisons</h2>
            <ul class="space-y-2 mb-10">
                <?php foreach ($comparison['related'] as $app): ?>
                <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\Comparison::class, 'detail'], ['app' => $app]); ?>" class="text-orange-400 hover:text-orange-300 font-semibold">Fusio vs <?php echo $names[$app]; ?></a></li>
                <?php endforeach; ?>
                <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\Comparison::class, 'show']); ?>" class="text-orange-400 hover:text-orange-300 font-semibold">All comparisons</a></li>
            </ul>

            <p class="text-sm text-slate-500">
                Last reviewed December 2026. Features and licenses change, please check the official sources:
                <?php foreach ($comparison['sources'] as $label => $href): ?>
                <a href="<?php echo $href; ?>" rel="noopener" target="_blank" class="text-slate-400 hover:text-white"><?php echo $label; ?></a> &middot;
                <?php endforeach; ?>
                This page is maintained by the Fusio project, corrections are welcome.
            </p>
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
                        <?php echo sha1_file($source); ?>
                    </code>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <a href="https://github.com/apioo/fusio-website/blob/main/resources/template/comparison/<?php echo pathinfo($source, PATHINFO_BASENAME); ?>"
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

<?php include(__DIR__ . '/footer.php'); ?>
