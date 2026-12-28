import puppeteer from 'puppeteer-core';
import assert from 'node:assert/strict';
const baseUrl = process.env.AUDIT_URL || 'http://127.0.0.1:8012';
const browser = await puppeteer.launch({executablePath: process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true, args: ['--disable-gpu', '--renderer-process-limit=1']});
try {
    const page = await browser.newPage();
    await page.setViewport({width: 1440, height: 900});
    const errors = [];
    page.on('pageerror', e => errors.push(e.message));
    await page.goto(baseUrl, {waitUntil: 'networkidle0'});
    await page.waitForFunction(() => document.querySelector('.bs-h4-img-active')?.swiper);
    assert.equal(await page.evaluate(() => !!window.anxAnalyticsStarted), false);
    assert.equal(await page.$$eval('main', a => a.length), 1);
    await page.click('button.decline-cookie');
    assert.equal(await page.evaluate(() => localStorage.getItem('cookie-consent')), '0');
    assert.equal(await page.evaluate(() => !!window.anxAnalyticsStarted), false);
    await page.reload({waitUntil: 'networkidle0'});
    assert.equal(await page.$eval('.cookie-popup-container', el => getComputedStyle(el).display), 'none');
    await page.evaluate(() => {
        const slider = document.querySelector('.bs-h4-img-active').swiper;
        slider.autoplay.stop();
        slider.slideToLoop(0, 0);
    });
    await page.screenshot({path:'output/lighthouse/after-desktop.png'});
    // Scroll through the page to exercise deferred slider/text initialization.
    await page.evaluate(async () => {
        for (let y = 0; y < document.body.scrollHeight; y += 650) {
            window.scrollTo(0, y);
            await new Promise(resolve => setTimeout(resolve, 100));
        }
        window.scrollTo(0, 0);
    });
    const slide = await page.evaluate(() => {
        const s = document.querySelector('.bs-h4-img-active').swiper;
        const previous = s.realIndex;
        s.slideNext(0);
        return {previous, next: s.realIndex};
    });
    assert.notEqual(slide.previous, slide.next);
    await page.evaluate(() => localStorage.removeItem('cookie-consent'));
    await page.reload({waitUntil:'networkidle0'});
    await page.click('button.accept-cookie');
    assert.equal(await page.evaluate(() => localStorage.getItem('cookie-consent')), '1');
    assert.equal(await page.evaluate(() => !!window.anxAnalyticsStarted), true);
    await page.evaluate(() => Calendly.initPopupWidget({url:'https://calendly.com/helengilmore-anxbuilds/30min'}));
    await page.waitForSelector('.calendly-overlay', {timeout:30000});
    console.log('PASS: slider, main landmark, consent decline/reload/accept, booking popup.', {errors});
    assert.deepEqual(errors, []);
    await page.evaluate(() => localStorage.setItem('cookie-consent', '0'));
    await page.close();
    const mobile = await browser.newPage();
    mobile.on('pageerror', e => errors.push(e.message));
    await mobile.setViewport({width:390,height:844,isMobile:true,deviceScaleFactor:1});
    await mobile.goto(baseUrl,{waitUntil:'networkidle0'});
    await mobile.waitForFunction(() => document.querySelector('.bs-h4-img-active img')?.complete && document.querySelector('.bs-h4-img-active img')?.naturalWidth > 0);
    await mobile.screenshot({path:'output/lighthouse/after-mobile.png'});
    await mobile.tap('.offcanvas_toggle');
    await mobile.waitForSelector('.offcanvas_box_active.active');
    console.log('Mobile menu opened.');
    console.log('Mobile overflow:', await mobile.evaluate(() => document.documentElement.scrollWidth > innerWidth));
    await mobile.close();
    const studio = await browser.newPage();
    studio.on('pageerror', e => errors.push(e.message));
    await studio.setViewport({width:1440,height:900});
    for (const route of ['/the-garden-haven','/the-forever-lodge','/the-garden-retreat']) {
        await studio.goto(baseUrl + route, {waitUntil:'domcontentloaded'});
        const card = await studio.$('.gl-spec-col');
        assert.ok(card, route + ' specification card exists');
        await card.evaluate(el => el.scrollIntoView());
        assert.equal(await card.evaluate(el => getComputedStyle(el).display), 'block');
    }
    assert.deepEqual(errors, []);
    console.log('PASS: mobile menu and all three studio specification layouts.');
} finally { await browser.close(); }
