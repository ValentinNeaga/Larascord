// Builds the Pagefind search index from the prerendered pages.
//
// Next.js writes the pages to .next/server/app, or to
// .next/server/route-cache/APP_PAGE/<hash>/$/ when a deployment adapter is
// used, as on Vercel. The adapter also copies public/ to .next/output/static
// during `next build`, so the index is written there too when it exists.

import { existsSync } from 'node:fs'
import { readdir, readFile } from 'node:fs/promises'
import path from 'node:path'
import * as pagefind from 'pagefind'

const server = '.next/server'
const pages = new Map()

async function collect(root, toPagePath) {
  if (!existsSync(root)) return

  for (const file of await readdir(root, { recursive: true })) {
    if (!file.endsWith('.html')) continue

    const pagePath = toPagePath(file)
    const content = await readFile(path.join(root, file), 'utf8')

    if (pagePath && content.includes('data-pagefind-body')) {
      pages.set(pagePath, content)
    }
  }
}

await collect(path.join(server, 'app'), (file) => file)
await collect(path.join(server, 'route-cache', 'APP_PAGE'), (file) => file.split(`${path.sep}$${path.sep}`)[1])

if (pages.size === 0) {
  console.error('No pages found to index in .next/server.')
  process.exit(1)
}

const { index } = await pagefind.createIndex()

for (const [sourcePath, content] of pages) {
  const { errors } = await index.addHTMLFile({ sourcePath, content })
  if (errors.length) throw new Error(errors.join('\n'))
}

const outputs = ['public/_pagefind']
if (existsSync('.next/output/static')) outputs.push('.next/output/static/_pagefind')

for (const outputPath of outputs) {
  const { errors } = await index.writeFiles({ outputPath })
  if (errors.length) throw new Error(errors.join('\n'))
}

await pagefind.close()

console.log(`Indexed ${pages.size} pages into ${outputs.join(' and ')}.`)
