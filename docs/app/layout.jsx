import { Footer, Layout, Navbar } from 'nextra-theme-docs'
import { Head } from 'nextra/components'
import { getPageMap } from 'nextra/page-map'
import 'nextra-theme-docs/style.css'

export const metadata = {
  title: {
    default: 'Larascord',
    template: '%s – Larascord',
  },
}

export default async function RootLayout({ children }) {
  return (
    <html lang="en" dir="ltr" suppressHydrationWarning>
      <Head />
      <body>
        <Layout
          navbar={<Navbar logo={<span>Larascord</span>} projectLink="https://github.com/ValentinNeaga/Larascord" />}
          footer={<Footer>Larascord © 2026 Valentin Neaga</Footer>}
          pageMap={await getPageMap()}
          docsRepositoryBase="https://github.com/ValentinNeaga/Larascord/blob/main/docs"
          copyPageButton={false}
        >
          {children}
        </Layout>
      </body>
    </html>
  )
}
