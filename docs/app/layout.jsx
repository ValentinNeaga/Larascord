import { Footer, Layout, Navbar } from 'nextra-theme-docs'
import { Head } from 'nextra/components'
import { getPageMap } from 'nextra/page-map'
import { Ubuntu_Sans, Ubuntu_Sans_Mono } from 'next/font/google'
import 'nextra-theme-docs/style.css'
import './theme.css'

const sans = Ubuntu_Sans({ subsets: ['latin'], variable: '--font-sans' })
const mono = Ubuntu_Sans_Mono({ subsets: ['latin'], variable: '--font-mono' })

export const metadata = {
  title: {
    default: 'Larascord',
    template: '%s – Larascord',
  },
}

const logo = (
  <span className="logo">
    <img className="logo-light" src="/logo-light.png" alt="Larascord" />
    <img className="logo-dark" src="/logo-dark.png" alt="Larascord" />
  </span>
)

export default async function RootLayout({ children }) {
  return (
    <html lang="en" dir="ltr" className={`${sans.variable} ${mono.variable}`} suppressHydrationWarning>
      <Head
        color={{ hue: 232, saturation: 85, lightness: { light: 56, dark: 74 } }}
        backgroundColor={{ light: '#f8f9fb', dark: '#16181d' }}
      />
      <body>
        <Layout
          navbar={<Navbar logo={logo} projectLink="https://github.com/ValentinNeaga/Larascord" />}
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
