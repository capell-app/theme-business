import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { after, before, test } from 'node:test'
import { chromium } from 'playwright'

const read = (path) =>
    readFileSync(new URL(`../../../${path}`, import.meta.url), 'utf8')
const foundation = read('theme-foundation/resources/css/theme/theme.css')
const business = read('theme-business/publishes/css/theme.css')

// The classes of Core's ContainerWidthEnum, which every one of these rows carries.
const utilities = `@layer theme, base, components, utilities;
    @layer base { *, ::before, ::after { box-sizing: border-box; border: 0 solid; margin: 0; padding: 0; } }
    @layer utilities {
        .px-\\[6\\%\\] { padding-inline: 6%; }
        .xl\\:container { width: 100%; }
        .mx-auto { margin-inline: auto; }
        .max-w-4xl { max-width: 56rem; }
        @media (width >= 80rem) { .xl\\:container { max-width: 80rem; } }
    }`

const page = (shell) => `
    <div class="${shell} ${shell && 'rco-site-header'}">
        <header><div class="capell-product-header__inner w-full px-[6%] xl:container mx-auto"><a>Logo</a></div></header>
    </div>
    <main class="capell-layout-main">
        <div class="layout-container ${shell}">
            <section class="widget capell-widget-default"><div class="px-[6%] xl:container mx-auto"><h1>Heading</h1></div></section>
            <section class="widget capell-page-content"><div class="px-[6%] xl:container capell-standard-page mx-auto max-w-4xl"><p>Text</p></div></section>
            <section class="widget capell-widget-default" id="full"><div class="@container">Whole width</div></section>
        </div>
    </main>`

let browser
before(async () => {
    browser = await chromium.launch({ channel: process.env.PLAYWRIGHT_CHANNEL })
})
after(async () => {
    await browser?.close()
})

for (const [theme, shell, styles] of [
    ['the default theme', '', foundation],
    ['Trades and Local Services', 'rco-shell', foundation + business],
]) {
    // Bug caught: the heading beside the first picture stood 56 pixels left of the logo and of the text under it.
    test(`logo, heading and text start on one line: ${theme}`, async (t) => {
        for (const width of [390, 768, 1280, 1600]) {
            const context = await browser.newContext({
                viewport: { width, height: 900 },
            })
            t.after(() => context.close())
            const tab = await context.newPage()
            await tab.setContent(
                `<!doctype html><html><head><style>${utilities}</style><style>${styles}</style></head><body>${page(shell)}</body></html>`,
            )
            const [logo, heading, text, full] = await tab.evaluate(() =>
                ['header a', 'h1', 'p', '#full > div'].map((selector) => {
                    const range = document.createRange()
                    range.selectNodeContents(document.querySelector(selector))

                    return range.getBoundingClientRect().left
                }),
            )

            assert.ok(
                Math.abs(logo - heading) < 1 && Math.abs(text - heading) < 1,
                `at ${width}: logo ${logo}, heading ${heading}, text ${text}`,
            )
            // A widget that takes the whole width keeps it.
            assert.equal(full, 0, `at ${width}`)
        }
    })
}
