---
blocks:
  - type: content
  - type: links
    items:
      - title: Cecil
        url: https://cecil.app
        color: '#163C56'
        thumbnail:
          type: icon
          value: solid:rocket
      - title: Code source du thème
        url: https://github.com/Cecilapp/theme-links
        color: '#000'
        thumbnail:
          type: icon
          value: brands:github
      - title: Faire un don
        url: https://www.paypal.com/donate/?hosted_button_id=B93F9MKHFX7T6
        color: '#FED13C'
        thumbnail:
          type: icon
          value: brands:paypal
      - title: Documentation
        url: https://cecil.app/documentation/
        thumbnail:
          type: icon
          value: book # icône « solid » par défaut
  - type: links
    options:
      color: css # ignore les couleurs des liens
    items:
      - title: Tailwind CSS
        url: https://tailwindcss.com
        color: '#38BDF8'
      - title: Font Awesome
        url: https://fontawesome.com
      - title: Twig
        url: https://twig.symfony.com
        thumbnail:
          type: none
  - type: links
    options:
      display: featured # grandes miniatures, au-dessus des titres
    items:
      - title: Une région de formation d'étoiles
        url: https://unsplash.com/photos/a-star-forming-region-in-the-sky-IjEtFjxXweE
        thumbnail:
          type: image
          value: https://images.unsplash.com/photo-1739614621579-8f8f396c7412?w=800
      - title: Cecil sur GitHub
        url: https://github.com/Cecilapp/Cecil
      - title: Lire le blog
        url: https://cecil.app/blog/
        color: '#163C56'
        thumbnail:
          type: icon
          value: regular:newspaper
      - title: Me at the zoo (vidéo YouTube)
        url: https://www.youtube.com/watch?v=jNQXAC9IVRw
        video: https://www.youtube.com/watch?v=jNQXAC9IVRw
        color: '#FF0000'
  - type: social
---
👋 Ceci est une démo du [thème _Links_](https://github.com/Cecilapp/theme-links) pour [Cecil](https://cecil.app).

La page est construite à partir de blocs : ce contenu, trois listes de liens (icônes et couleurs, images des sites, miniatures mises en avant et vidéo) et les identités sociales.
