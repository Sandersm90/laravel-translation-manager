<?php
/** @see \Barryvdh\TranslationManager\Controller::getIndex() */
/** @var array $translations */
/** @var array|string[] $groups */
/** @var array|string[] $locales */
/** @var string $group */
/** @var int $numTranslations */
/** @var int $numChanged */
/** @var string $editUrl */
/** @var bool $deleteEnabled */
$hasGroup = $group ?? false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title>Translation Manager<?php if ($hasGroup): ?> — <?= e($group) ?><?php endif; ?></title>
    <meta name="csrf-token" content="<?php echo csrf_token() ?>">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-slate-100 min-h-screen" x-data="app()">

<!-- ═══════════════════════════════════════════════════════════ HEADER -->
<header class="bg-slate-900 sticky top-0 z-20 h-14 flex items-center shadow-md">
    <div class="px-5 flex items-center gap-2 min-w-0">
        <a href="<?php echo action('\Barryvdh\TranslationManager\Controller@getIndex') ?>"
           class="text-white font-semibold text-sm tracking-wide hover:text-slate-300 transition-colors shrink-0">
            Translation Manager
        </a>
        <?php if ($hasGroup): ?>
        <span class="text-slate-600 text-sm">/</span>
        <span class="text-slate-400 text-sm font-mono truncate"><?= e($group) ?></span>
        <?php endif; ?>
    </div>
</header>

<!-- ═══════════════════════════════════════════════════════════ ALERTS -->
<div class="px-5 pt-4 space-y-2">
    <div x-show="showImportSuccess" x-cloak
         class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg px-4 py-3 text-sm">
        <svg class="h-4 w-4 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        Done importing — processed <strong class="mx-1" x-text="importCount"></strong> items. Reloading…
    </div>
    <div x-show="showFindSuccess" x-cloak
         class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg px-4 py-3 text-sm">
        <svg class="h-4 w-4 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        Found <strong class="mx-1" x-text="findCount"></strong> translations. Reloading…
    </div>
    <div x-show="showPublishSuccess" x-cloak
         class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg px-4 py-3 text-sm">
        <svg class="h-4 w-4 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        Published translations for group <strong class="mx-1"><?= e($group ?? '') ?></strong>.
    </div>
    <div x-show="showPublishAllSuccess" x-cloak
         class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg px-4 py-3 text-sm">
        <svg class="h-4 w-4 shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        All translations published successfully.
    </div>
</div>

<?php if (!$hasGroup): ?>
<!-- ═══════════════════════════════════════════════════════════ INDEX PAGE -->
<div class="px-5 py-5 grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- LEFT COLUMN (2/3): Group selection + Tools -->
    <div class="lg:col-span-2 space-y-5">

        <!-- Groups card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-slate-700">Groups</h2>
                <p class="text-xs text-slate-400 mt-0.5">Select a group to edit, or create a new one.</p>
            </div>
            <div class="p-5">
                <form method="POST" action="<?php echo action('\Barryvdh\TranslationManager\Controller@postAddGroup') ?>">
                    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                    <div class="mb-4">
                        <label class="block text-xs font-medium text-slate-600 mb-1.5">Active group</label>
                        <select name="group" id="group"
                                @change="navigateToGroup($event.target.value)"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400">
                            <?php foreach ($groups as $key => $value): ?>
                                <option value="<?php echo e($key) ?>"><?php echo e($value) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex gap-3">
                        <input type="text" name="new-group" placeholder="New group name…"
                               class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400" />
                        <button type="submit" name="add-group" value="Add and edit keys"
                                class="shrink-0 bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer">
                            Create &amp; edit
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tools card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-slate-700">Tools</h2>
                <p class="text-xs text-slate-400 mt-0.5">Import translations from language files, or scan your codebase for keys.</p>
            </div>
            <div class="p-5 flex flex-col sm:flex-row gap-4">
                <form @submit.prevent="importTranslations($el)"
                      action="<?php echo action('\Barryvdh\TranslationManager\Controller@postImport') ?>"
                      class="flex-1">
                    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Import mode</label>
                    <div class="flex gap-2">
                        <select name="replace"
                                class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400">
                            <option value="0">Append new translations</option>
                            <option value="1">Replace existing translations</option>
                        </select>
                        <button type="submit"
                                :disabled="importing"
                                class="shrink-0 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer"
                                x-text="importing ? 'Importing…' : 'Import'"></button>
                    </div>
                </form>
                <div class="sm:border-l sm:border-slate-100 sm:pl-4 flex flex-col justify-end">
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Find in codebase</label>
                    <form @submit.prevent="findTranslations($el)"
                          action="<?php echo action('\Barryvdh\TranslationManager\Controller@postFind') ?>">
                        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                        <button type="submit"
                                :disabled="finding"
                                class="w-full bg-slate-100 hover:bg-slate-200 disabled:opacity-50 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer"
                                x-text="finding ? 'Scanning…' : 'Scan for keys'"></button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info banner -->
        <div class="flex gap-2 items-start text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
            <svg class="h-4 w-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <span>Translations are not visible in your app until exported via
                <code class="bg-amber-100 px-1 rounded font-mono">php artisan translation:export</code>
                or the publish button on a group page.</span>
        </div>

    </div>

    <!-- RIGHT COLUMN (1/3): Locales + Export -->
    <div class="space-y-5">

        <!-- Locales card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-slate-700">Locales</h2>
                <p class="text-xs text-slate-400 mt-0.5">Manage supported language locales.</p>
            </div>
            <div class="p-5">
                <form method="POST"
                      action="<?php echo action('\Barryvdh\TranslationManager\Controller@postRemoveLocale') ?>"
                      @submit.prevent="if (confirm('Are you sure? This will remove the locale and all its translations.')) $el.submit()">
                    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                    <div class="flex flex-wrap gap-1.5 mb-4">
                        <?php foreach ($locales as $locale): ?>
                            <span class="inline-flex items-center gap-1 bg-slate-100 border border-slate-200 rounded-full pl-2.5 pr-1 py-0.5 text-xs font-medium text-slate-700">
                                <?php echo e($locale) ?>
                                <button type="submit"
                                        name="remove-locale[<?php echo e($locale) ?>]"
                                        value="1"
                                        class="h-4 w-4 rounded-full flex items-center justify-center text-slate-400 hover:bg-red-100 hover:text-red-500 transition-colors cursor-pointer leading-none"
                                        title="Remove <?php echo e($locale) ?>">
                                    &times;
                                </button>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </form>
                <form method="POST" action="<?php echo action('\Barryvdh\TranslationManager\Controller@postAddLocale') ?>">
                    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
                    <div class="flex gap-2">
                        <input type="text" name="new-locale" placeholder="e.g. fr, de, nl…"
                               class="flex-1 min-w-0 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400" />
                        <button type="submit"
                                class="shrink-0 bg-slate-800 hover:bg-slate-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer">
                            Add
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Export all card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="text-sm font-semibold text-slate-700">Export all</h2>
                <p class="text-xs text-slate-400 mt-0.5">Publish all groups to language files at once.</p>
            </div>
            <div class="p-5">
                <button @click="publishAll()"
                        :disabled="publishingAll"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors cursor-pointer"
                        x-text="publishingAll ? 'Publishing…' : 'Publish all groups'"></button>
            </div>
        </div>

    </div>

</div>
<?php endif; ?>

<?php if ($hasGroup): ?>
<!-- ═══════════════════════════════════════════════════════════ GROUP PAGE -->

<!-- Sticky toolbar -->
<div class="bg-white border-b border-slate-200 sticky top-14 z-10 shadow-sm">
    <div class="px-5 h-12 flex items-center gap-3">
        <!-- Group selector -->
        <select @change="navigateToGroup($event.target.value)"
                class="border border-slate-300 rounded-lg px-2.5 py-1 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400 max-w-48">
            <?php foreach ($groups as $key => $value): ?>
                <option value="<?php echo e($key) ?>"<?php echo $key == $group ? ' selected' : '' ?>><?php echo e($value) ?></option>
            <?php endforeach; ?>
        </select>

        <!-- Stats badge -->
        <span class="hidden sm:inline-flex items-center gap-1.5 text-xs text-slate-500 bg-slate-100 rounded-full px-2.5 py-1">
            <span class="font-medium text-slate-700"><?= $numTranslations ?></span> keys
            <?php if ($numChanged > 0): ?>
            <span class="w-px h-3 bg-slate-300"></span>
            <span class="text-amber-600 font-medium"><?= $numChanged ?></span> changed
            <?php endif; ?>
        </span>

        <div class="flex-1"></div>

        <!-- Actions -->
        <a href="<?= action('\Barryvdh\TranslationManager\Controller@getIndex') ?>"
           class="text-slate-500 hover:text-slate-700 px-3 py-1 rounded-lg text-sm transition-colors hidden sm:block">
            ← Back
        </a>
        <button @click="publishTranslations()"
                :disabled="publishing"
                class="bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition-colors cursor-pointer"
                x-text="publishing ? 'Publishing…' : 'Publish'"></button>
    </div>
</div>

<!-- Group tools -->
<div class="px-5 py-4 grid grid-cols-1 lg:grid-cols-2 gap-4">

    <!-- Add keys -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-4 py-3 border-b border-slate-100">
            <h2 class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Add keys</h2>
        </div>
        <form action="<?php echo action('\Barryvdh\TranslationManager\Controller@postAdd', [$group]) ?>"
              method="POST" class="p-4 flex gap-3">
            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
            <textarea name="keys" rows="2"
                      placeholder="One key per line, without the group prefix…"
                      class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400 resize-none"></textarea>
            <button type="submit"
                    class="shrink-0 self-end bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer">
                Add keys
            </button>
        </form>
    </div>

    <!-- Auto translate -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Auto translate</h2>
            <button @click="showAutoTranslate = !showAutoTranslate"
                    class="text-xs text-indigo-600 hover:text-indigo-800 font-medium cursor-pointer transition-colors"
                    x-text="showAutoTranslate ? 'Hide' : 'Configure'"></button>
        </div>
        <div x-show="!showAutoTranslate" class="px-4 py-3">
            <p class="text-xs text-slate-400">Automatically fill missing translations using Google Translate API.</p>
        </div>
        <form x-show="showAutoTranslate" x-cloak
              method="POST"
              action="<?php echo action('\Barryvdh\TranslationManager\Controller@postTranslateMissing') ?>"
              class="p-4 grid grid-cols-2 gap-3">
            <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="with-translations" value="1">
            <input type="hidden" name="file" value="<?= e($group) ?>">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1" for="base-locale">Source locale</label>
                <select name="base-locale" id="base-locale"
                        x-init="$el.value = localStorage.getItem('base_locale') || $el.value"
                        @change="localStorage.setItem('base_locale', $event.target.value)"
                        class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400">
                    <?php foreach ($locales as $locale): ?>
                        <option value="<?= e($locale) ?>"><?= e($locale) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1" for="new-locale">Target locale</label>
                <input type="text" name="new-locale" id="new-locale" placeholder="e.g. fr"
                       class="w-full border border-slate-300 rounded-lg px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-400" />
            </div>
            <?php if (!config('laravel_google_translate.google_translate_api_key')): ?>
            <p class="col-span-2 text-xs text-slate-400 bg-slate-50 rounded-lg px-3 py-2">
                Install <code class="font-mono text-slate-600">tanmuhittin/laravel-google-translate</code> and configure your API key to enable this feature.
            </p>
            <?php endif; ?>
            <button type="submit"
                    class="col-span-2 bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors cursor-pointer">
                Translate missing
            </button>
        </form>
    </div>

</div>

<!-- Translations table -->
<div class="px-5 pb-8">
    <div class="overflow-auto rounded-xl border border-slate-200 shadow-sm"
         style="max-height: calc(100vh - 56px - 48px - 2rem)">
        <table class="w-full text-sm border-collapse bg-white">
            <thead class="sticky top-0 z-10">
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="text-left px-4 py-2.5 font-medium text-slate-500 text-xs uppercase tracking-wide w-44">Key</th>
                    <?php foreach ($locales as $locale): ?>
                        <th class="text-left px-4 py-2.5 font-medium text-slate-500 text-xs uppercase tracking-wide"><?= e($locale) ?></th>
                    <?php endforeach; ?>
                    <?php if ($deleteEnabled): ?>
                        <th class="px-4 py-2.5 w-10"></th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($translations as $key => $translation): ?>
                    <tr id="<?php echo e($key) ?>" class="group/row hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-2.5 font-mono text-xs text-slate-400 align-top break-all leading-5">
                            <?php echo e($key) ?>
                        </td>
                        <?php foreach ($locales as $locale): ?>
                            <?php $t = isset($translation[$locale]) ? $translation[$locale] : null ?>
                            <td class="px-4 py-2.5 align-top"
                                x-data="editableCell(<?= htmlspecialchars(json_encode([
                                    'pk'      => $t ? (int) $t->id : 0,
                                    'name'    => $locale . '|' . $key,
                                    'value'   => $t ? $t->value : '',
                                    'status'  => $t ? (int) $t->status : 0,
                                    'editUrl' => $editUrl,
                                ]), ENT_QUOTES, 'UTF-8') ?>)">
                                <!-- Display mode -->
                                <div @click="startEdit()"
                                     x-show="!editing"
                                     :class="status === 1 ? 'font-semibold text-slate-800' : 'text-slate-600'"
                                     class="min-h-5 cursor-text rounded-md px-2 py-1 -mx-2 -my-1 text-sm leading-5 hover:bg-indigo-50 transition-colors">
                                    <span x-text="value" x-show="value" class="whitespace-pre-wrap"></span><span x-show="!value" class="text-slate-300 text-xs select-none">—</span>
                                </div>
                                <!-- Edit mode -->
                                <div x-show="editing" x-cloak class="flex flex-col gap-1.5">
                                    <textarea x-ref="textarea"
                                              x-model="editValue"
                                              @keydown.escape.prevent="cancel()"
                                              @keydown.ctrl.enter.prevent="save()"
                                              rows="3"
                                              class="border border-indigo-400 rounded-lg px-2 py-1.5 text-sm w-full min-w-40 focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-y bg-indigo-50/30"></textarea>
                                    <div class="flex items-center gap-1.5">
                                        <button @click="save()"
                                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-0.5 rounded-md text-xs font-medium transition-colors cursor-pointer">
                                            Save
                                        </button>
                                        <button @click="cancel()"
                                                class="text-slate-400 hover:text-slate-600 px-1.5 py-0.5 rounded-md text-xs transition-colors cursor-pointer">
                                            Cancel
                                        </button>
                                        <span class="text-slate-300 text-xs ml-1">Ctrl+↵ to save</span>
                                    </div>
                                </div>
                            </td>
                        <?php endforeach; ?>
                        <?php if ($deleteEnabled): ?>
                            <td class="px-4 py-2.5 align-top"
                                x-data="deleteCell(<?= htmlspecialchars(json_encode([
                                    'url'        => action('\Barryvdh\TranslationManager\Controller@postDelete', [$group, $key]),
                                    'rowId'      => $key,
                                    'confirmMsg' => "Delete all translations for '{$key}'?",
                                ]), ENT_QUOTES, 'UTF-8') ?>)">
                                <button @click="deleteKey()"
                                        :disabled="deleting"
                                        class="opacity-0 group-hover/row:opacity-100 text-slate-300 hover:text-red-500 disabled:opacity-50 p-1 rounded transition-all cursor-pointer"
                                        title="Delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>

<script>
    const _csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function app() {
        return {
            importing: false,
            finding: false,
            publishing: false,
            publishingAll: false,
            showAutoTranslate: false,

            showImportSuccess: false,
            importCount: 0,
            showFindSuccess: false,
            findCount: 0,
            showPublishSuccess: false,
            showPublishAllSuccess: false,

            navigateToGroup(group) {
                if (group) {
                    window.location.href = '<?php echo action('\Barryvdh\TranslationManager\Controller@getView') ?>/' + group;
                } else {
                    window.location.href = '<?php echo action('\Barryvdh\TranslationManager\Controller@getIndex') ?>';
                }
            },

            async importTranslations(form) {
                this.importing = true;
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': _csrfToken },
                        body: new FormData(form),
                    });
                    const data = await res.json();
                    this.importCount = data.counter;
                    this.showImportSuccess = true;
                    setTimeout(() => window.location.reload(), 1500);
                } finally {
                    this.importing = false;
                }
            },

            async findTranslations(form) {
                if (!confirm('Are you sure you want to scan your app folder? All found translation keys will be added to the database.')) return;
                this.finding = true;
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': _csrfToken },
                        body: new FormData(form),
                    });
                    const data = await res.json();
                    this.findCount = data.counter;
                    this.showFindSuccess = true;
                    setTimeout(() => window.location.reload(), 1500);
                } finally {
                    this.finding = false;
                }
            },

            async publishTranslations() {
                if (!confirm("Publish translations for group '<?php echo e($group ?? '') ?>'? This will overwrite existing language files.")) return;
                this.publishing = true;
                try {
                    await fetch('<?php echo isset($group) ? action('\Barryvdh\TranslationManager\Controller@postPublish', $group) : '' ?>', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': _csrfToken, 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: '_token=' + _csrfToken,
                    });
                    this.showPublishSuccess = true;
                } finally {
                    this.publishing = false;
                }
            },

            async publishAll() {
                if (!confirm('Publish all translation groups? This will overwrite all existing language files.')) return;
                this.publishingAll = true;
                try {
                    await fetch('<?php echo action('\Barryvdh\TranslationManager\Controller@postPublish', '*') ?>', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': _csrfToken, 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: '_token=' + _csrfToken,
                    });
                    this.showPublishAllSuccess = true;
                } finally {
                    this.publishingAll = false;
                }
            },
        };
    }

    function editableCell(config) {
        return {
            editing: false,
            value: config.value,
            editValue: config.value,
            status: config.status,

            startEdit() {
                this.editValue = this.value;
                this.editing = true;
                this.$nextTick(() => this.$refs.textarea && this.$refs.textarea.focus());
            },

            async save() {
                this.editing = false;
                if (this.editValue === this.value) return;
                const res = await fetch(config.editUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': _csrfToken, 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ name: config.name, value: this.editValue, pk: config.pk, _token: _csrfToken }),
                });
                if (res.ok) {
                    this.value = this.editValue;
                    this.status = 1;
                }
            },

            cancel() {
                this.editValue = this.value;
                this.editing = false;
            },
        };
    }

    function deleteCell(config) {
        return {
            deleting: false,
            async deleteKey() {
                if (!confirm(config.confirmMsg)) return;
                this.deleting = true;
                await fetch(config.url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': _csrfToken, 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ _token: _csrfToken, id: config.rowId }),
                });
                document.getElementById(config.rowId)?.remove();
            },
        };
    }
</script>

</body>
</html>
