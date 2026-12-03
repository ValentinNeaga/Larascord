import nextra from 'nextra'

const withNextra = nextra({
  defaultShowCopyCode: true,
})

export default withNextra({
  agentRules: false,
  devIndicators: false,
  experimental: {
    agentUpgrade: false,
  },
  turbopack: {
    root: import.meta.dirname,
  },
})
