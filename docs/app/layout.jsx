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
          navbar={<Navbar logo={<span>Larascord</span>} projectLink="https://github.com/JakyeRU/Larascord" />}
          footer={<Footer>Larascord © 2023 by Jakye</Footer>}
          pageMap={await getPageMap()}
          docsRepositoryBase="https://github.com/JakyeRU/Larascord/blob/main/docs"
        >
          {children}
        </Layout>
      </body>
    </html>
  )
}
