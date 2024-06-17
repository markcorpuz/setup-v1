// This file controls how Tailwind processes your CSS. For details, see
// https://tailwindcss.com/docs/configuration

module.exports = 
{
  //
  // WARNING: By default, CodeKit automatically populates the `content` array with all entries from [Project Settings > PurgeCSS]
  // in CodeKit's UI. If you add ANY entries to the `content` array here, CodeKit will not auto-populate the array; it becomes your
  // responsibility to include every type of file in your project that uses CSS rules. It is preferable to edit the PurgeCSS content 
  // list in CodeKit's UI.
  // 
  // WARNING: DO NOT delete `content` or comment it out. If you do, CodeKit will treat this as a Tailwind 2.x project instead of 3.x. 
  //
  content: [],


  //
  // All other TailwindCSS options are 100% under your control. Edit this config file as shown in the Tailwind Docs
  // to enable the settings or customizations you need.
  // 
  theme: {
    extend: {
      colors: {},
      fontFamily: {
        'main':                ['Helvetica', 'Arial', 'sans-serif'],
        'heading':             ['Helvetica', 'Arial', 'sans-serif'],
        'meta':                ['Helvetica', 'Arial', 'sans-serif'],

        'gothic':              ['Century Gothic', 'CenturyGothic', 'AppleGothic', 'sans-serif'],
        'hard':                ['Helvetica', 'Arial', 'sans-serif'],
        'serif':               ['Garamond', 'Baskerville', 'Times New Roman', 'serif'],
        'sanserif':            ['Helvetica', 'Arial', 'sans-serif'],
      },
      fontSize: {
        'tiny3x':              ['var(--size-tiny3x)', 'var(--leading-tiny3x)'],
        'tiny2x':              ['var(--size-tiny2x)', 'var(--leading-tiny2x)'],
        'tiny':                ['var(--size-tiny)', 'var(--leading-tiny)'],
        'smaller':             ['var(--size-smaller)', 'var(--leading-smaller)'],
        'small':               ['var(--size-small)', 'var(--leading-small)'],
        'base':                ['var(--size-base)', 'var(--leading-base)'],
        'main':                ['var(--size-main)', 'var(--leading-main)'],
        'medium':              ['var(--size-medium)', 'var(--leading-medium)'],
        'medium2x':            ['var(--size-medium2x)', 'var(--leading-medium2x)'],
        'medium3x':            ['var(--size-medium3x)', 'var(--leading-medium3x)'],
        'medium4x':            ['var(--size-medium4x)', 'var(--leading-medium4x)'],
        'large':               ['var(--size-large)', 'var(--leading-large)'],
        'larger':              ['var(--size-larger)', 'var(--leading-larger)'],
        'largest':             ['var(--size-largest)', 'var(--leading-largest)'],
        'huge':                ['var(--size-huge)', 'var(--leading-huge)'],
        'huge2x':              ['var(--size-huge2x)', 'var(--leading-huge2x)'],
        'huge3x':              ['var(--size-huge3x)', 'var(--leading-huge3x)'],
      },
      borderWidth: {},
      borderRadius: {},
      spacing: {  
        'zero':               '0',                          // 0
        'px':                 '1px',                        // 1px
        'line':               'var(--size-line)',           // 1px
        'line2x':             'var(--size-line2x)',         // 2px
        'tiny3x':             'var(--size-tiny3x)',         // 5px
        'tiny2x':             'var(--size-tiny2x)',         // 8px
        'tiny':               'var(--size-tiny)',           // 10px
        'smaller':            'var(--size-smaller)',        // 12px
        'small':              'var(--size-small)',          // 14px
        'base':               'var(--size-base)',           // 16px
        'main':               'var(--size-main)',           // 18px
        'medium':             'var(--size-medium)',         // 20px
        'medium2x':           'var(--size-medium2x)',       // 24px
        'default':            'var(--size-default)',        // 24px
        'medium3x':           'var(--size-medium3x)',       // 30px
        'medium4x':           'var(--size-medium4x)',       // 32px
        'large':              'var(--size-large)',          // 36px
        'larger':             'var(--size-larger)',         // 48px
        'largest':            'var(--size-largest)',        // 60px
        'huge':               'var(--size-huge)',           // 72px
        'huge2x':             'var(--size-huge2x)',         // 96px
        'huge3x':             'var(--size-huge3x)',         // 128px
        'edges':              'var(--size-edges)',          // 32px
      },
      width: {
        'tinywidth':          'var(--width-tiny)',          // 320px
        'smallwidth':         'var(--width-small)',         // 512px
        'mediumwidth':        'var(--width-medium-wgap)',   // 768px
        'mediumxwidth':       'var(--width-mediumx)',       // 832px
        'largewidth':         'var(--width-large)',         // 1024px
        'largexwidth':        'var(--width-largex)',        // 1088px
        'largerwidth':        'var(--width-larger)',        // 1136px
        'largerxwidth':       'var(--width-largerx)',       // 1280px
        'maxwidth':           'var(--width-max)',           // 2560px
      },
      maxWidth: {
        'tinywidth':          'var(--width-tiny)',          // 320px
        'smallwidth':         'var(--width-small)',         // 512px
        'mediumwidth':        'var(--width-medium-wgap)',   // 768px
        'mediumxwidth':       'var(--width-mediumx)',       // 832px
        'largewidth':         'var(--width-large)',         // 1024px
        'largexwidth':        'var(--width-largex)',        // 1088px
        'largerwidth':        'var(--width-larger)',        // 1136px
        'largerxwidth':       'var(--width-largerx)',       // 1280px
        'maxwidth':           'var(--width-max)',           // 2560px
      },
      screens: {
        'tinyscreen':         '320px',
        'smallscreen':        '512px',
        'mediumscreen':       '768px',
        'mediumxscreen':      '832px',
        'largescreen':        '1024px',
        'largexscreen':       '1088px',
        'largerscreen':       '1136px',
        'largerxscreen':      '1280px',
        'maxscreen':          '2560px',

        'maxscreen':          {'max': '2560px'},
        'largerxmaxscreen':   {'max': '1280px'},
        'largermaxscreen':    {'max': '1136px'},
        'largexmaxscreen':    {'max': '1088px'},
        'largemaxscreen':     {'max': '1024px'},
        'mediumxmaxscreen':   {'max': '832px'},
        'mediummaxscreen':    {'max': '768px'},
        'smallmaxscreen':     {'max': '512px'},
        'tinymaxscreen':      {'max': '320px'},
      },
    }
  },

  variants: {},

  //
  // If you want to run any Tailwind plugins (such as 'tailwindcss-typography'), simply install those into the Project via the
  // Packages area in CodeKit, then pass their names (and, optionally, any configuration values) here. 
  // Full file paths are not necessary; CodeKit will find them.
  //
  plugins: []
}