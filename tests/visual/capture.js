/**
 * Baseline screenshot script voor Criminals PHP game.
 * Viewport: 1024×768 (game-layout is gefixed op 800px breed).
 * Gebruik: node capture.js
 * Vereiste: Docker dev-omgeving draait op localhost:8080
 */
const { chromium } = require('playwright');
const path = require('path');
const fs = require('fs');

const BASE_URL    = 'http://localhost:8080';
const BASELINE    = path.join(__dirname, 'baseline');
const VIEWPORT    = { width: 1024, height: 768 };
const GAME_WIDTH  = 800; // gedocumenteerde vaste breedte van de layout

const CREDS = {
  user:  { login: 'dealer1', pass: 'test123' },
  admin: { login: 'admin',   pass: 'test123' },
};

const ANON_PAGES = [
  { url: 'index.php',  name: 'index'  },
  { url: 'home.php',   name: 'home'   },
  { url: 'login.php',  name: 'login'  },
  { url: 'signup.php', name: 'signup' },
  { url: 'help.php',   name: 'help'   },
];

const USER_PAGES = [
  { url: 'index.php',              name: 'index'           },
  { url: 'hq.php',                 name: 'hq'              },
  { url: 'profile.php',            name: 'profile'         },
  { url: 'edit.php',               name: 'edit'            },
  { url: 'list.php',               name: 'list'            },
  { url: 'shop.php',               name: 'shop'            },
  { url: 'bank.php',               name: 'bank'            },
  { url: 'donate.php',             name: 'donate'          },
  { url: 'casino.php',             name: 'casino'          },
  { url: 'click.php',              name: 'click'           },
  { url: 'attack.php',             name: 'attack'          },
  { url: 'message.php',            name: 'message'         },
  { url: 'log.php',                name: 'log'             },
  { url: 'clan.php?p=list',        name: 'clan-list'       },
  { url: 'clan.php?x=TestClan',    name: 'clan-profile'    },
  { url: 'clanbank.php',           name: 'clanbank'        },
  { url: 'clanhq.php?p=members',   name: 'clanhq-members'  },
  { url: 'clanhq.php?p=recruits',  name: 'clanhq-recruits' },
  { url: 'clanhq.php?p=info',      name: 'clanhq-info'     },
  { url: 'clanshop.php',           name: 'clanshop'        },
  { url: 'clanwar.php',            name: 'clanwar'         },
];

const ADMIN_PAGES = [
  { url: 'index.php',              name: 'index-admin'     },
  { url: 'admin.php?p=search',     name: 'admin'           },
  { url: 'admin.php?p=massmsg',    name: 'admin-massmsg'   },
  { url: 'admin.php?p=adminmsg',   name: 'admin-adminmsg'  },
  { url: 'admin.php?p=donate',     name: 'admin-donate'    },
  { url: 'admin-basic.php',        name: 'admin-basic'     },
  { url: 'admin-msg.php',          name: 'admin-msg'       },
  { url: 'admin-search.php',       name: 'admin-search'    },
  { url: 'admin-userinfo.php',     name: 'admin-userinfo'  },
];

async function doLogin(ctx, creds) {
  const page = await ctx.newPage();
  await page.goto(`${BASE_URL}/login.php`);
  await page.fill('input[name="login"]', creds.login);
  await page.fill('input[name="pass"]',  creds.pass);
  await Promise.all([
    page.waitForLoadState('networkidle'),
    page.click('input[type="submit"]'),
  ]);
  await page.close();
}

async function captureSet(ctx, pages, suffix) {
  const page = await ctx.newPage();
  for (const { url, name } of pages) {
    await page.goto(`${BASE_URL}/${url}`, { waitUntil: 'networkidle' });
    // Extra wachttijd voor index.php zodat de iframe geladen is
    if (name.startsWith('index')) {
      await page.waitForTimeout(1500);
    }
    const file = path.join(BASELINE, `${name}-${suffix}.png`);
    await page.screenshot({ path: file, fullPage: true });
    console.log(`  ✓  ${name}-${suffix}.png`);
  }
  await page.close();
}

async function runTheme(browser, version) {
  const theme = `v${version}`;
  const vCookie = { name: 'v', value: String(version), domain: 'localhost', path: '/' };

  console.log(`\n── Thema ${theme} ──────────────────────────`);

  // Anoniem
  console.log('\n  [Niet ingelogd]');
  {
    const ctx = await browser.newContext({ viewport: VIEWPORT });
    await ctx.addCookies([vCookie]);
    await captureSet(ctx, ANON_PAGES, `${theme}-anon`);
    await ctx.close();
  }

  // Ingelogd als dealer1
  console.log('\n  [Ingelogd als dealer1]');
  {
    const ctx = await browser.newContext({ viewport: VIEWPORT });
    await ctx.addCookies([vCookie]);
    await doLogin(ctx, CREDS.user);
    await captureSet(ctx, USER_PAGES, `${theme}-loggedin`);
    await ctx.close();
  }

  // Ingelogd als admin
  console.log('\n  [Ingelogd als admin]');
  {
    const ctx = await browser.newContext({ viewport: VIEWPORT });
    await ctx.addCookies([vCookie]);
    await doLogin(ctx, CREDS.admin);
    await captureSet(ctx, ADMIN_PAGES, `${theme}-admin`);
    await ctx.close();
  }
}

async function main() {
  fs.mkdirSync(BASELINE, { recursive: true });

  console.log(`Viewport : ${VIEWPORT.width}×${VIEWPORT.height}px`);
  console.log(`Game-breedte : ${GAME_WIDTH}px (vaste layout)`);
  console.log(`Doel-map : ${BASELINE}`);

  const browser = await chromium.launch();

  await runTheme(browser, 1);
  await runTheme(browser, 2);

  await browser.close();

  const count = fs.readdirSync(BASELINE).filter(f => f.endsWith('.png')).length;
  console.log(`\nKlaar — ${count} screenshots opgeslagen in tests/visual/baseline/`);
}

main().catch(err => {
  console.error(err);
  process.exit(1);
});
