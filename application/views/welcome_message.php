<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Viaan Ghorpade | Young Pianist</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome Icons CDN -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/20I1QGX4m0wNgKpWkqVJv1+4uGT1vY60xHh6GkK8F2Zx4DgN5fQ5aQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />

  <!-- Google Font CDN -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
  >

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            inter: ['Inter', 'sans-serif']
          }
        }
      }
    }
  </script>

  <style>
    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Inter', sans-serif;
    }

    .fade-up {
      opacity: 0;
      transform: translateY(24px);
      animation: fadeUp 0.8s ease forwards;
    }

    .fade-scale {
      opacity: 0;
      transform: scale(0.96);
      animation: fadeScale 0.9s ease forwards;
    }

    .delay-150 {
      animation-delay: 0.15s;
    }

    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeScale {
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
  </style>
</head>

<body class="bg-white text-neutral-950">

  <main class="min-h-screen bg-white text-neutral-950">

    <!-- Navigation -->
    <nav class="fixed left-0 top-0 z-50 w-full border-b border-neutral-100 bg-white/85 backdrop-blur-xl">
      <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-10">
        <div class="text-lg font-semibold tracking-tight">
          Viaan Ghorpade
        </div>

        <div class="hidden items-center gap-8 text-sm text-neutral-600 md:flex">
          <a href="#about" class="transition hover:text-neutral-950">About</a>
          <a href="#achievements" class="transition hover:text-neutral-950">Achievements</a>
          <a href="#performances" class="transition hover:text-neutral-950">Performances</a>
          <a href="#gallery" class="transition hover:text-neutral-950">Gallery</a>
          <a href="#contact" class="transition hover:text-neutral-950">Contact</a>
        </div>
      </div>
    </nav>

    <!-- Hero -->
    <section class="relative overflow-hidden px-6 pb-20 pt-36 lg:px-10 lg:pb-28 lg:pt-44">
      <div class="absolute right-0 top-24 h-72 w-72 rounded-full bg-neutral-100 blur-3xl"></div>

      <div class="mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-[1.05fr_0.95fr]">

        <div class="fade-up relative z-10">
          <p class="mb-5 inline-flex rounded-full border border-neutral-200 px-4 py-2 text-sm text-neutral-600">
            Young Pianist • Classical Performer • Dubai
          </p>

          <h1 class="max-w-4xl text-5xl font-semibold leading-[1.02] tracking-[-0.045em] text-neutral-950 md:text-7xl lg:text-8xl">
            A young pianist with a growing classical voice.
          </h1>

          <p class="mt-8 max-w-2xl text-lg leading-8 text-neutral-600 md:text-xl">
            Viaan Ghorpade’s digital portfolio brings together his musical journey, achievements, performances, videos and photographs in one elegant space.
          </p>

          <div class="mt-10 flex flex-col gap-4 sm:flex-row">
            <a
              href="#performances"
              class="inline-flex h-12 items-center justify-center rounded-full bg-neutral-950 px-7 text-base font-medium text-white transition hover:bg-neutral-800"
            >
              Watch Performances
              <i class="fa-solid fa-play ml-2 text-sm"></i>
            </a>

            <a
              href="#achievements"
              class="inline-flex h-12 items-center justify-center rounded-full border border-neutral-300 bg-white px-7 text-base font-medium text-neutral-950 transition hover:bg-neutral-100"
            >
              View Achievements
              <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
            </a>
          </div>
        </div>

        <div class="fade-scale delay-150 relative">
          <div class="aspect-[4/5] overflow-hidden rounded-[2rem] bg-neutral-100 shadow-2xl shadow-neutral-200">
            <img
              src="https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?q=80&w=1400&auto=format&fit=crop"
              alt="Pianist performing on stage"
              class="h-full w-full object-cover"
            />
          </div>

          <div class="absolute -bottom-8 left-6 right-6 rounded-3xl border border-neutral-100 bg-white/90 p-5 shadow-xl backdrop-blur">
            <p class="text-sm uppercase tracking-[0.22em] text-neutral-400">
              Featured
            </p>

            <div class="mt-2 flex items-center justify-between gap-4">
              <div>
                <h3 class="text-lg font-semibold">
                  Moonlight Sonata
                </h3>
                <p class="text-sm text-neutral-500">
                  Performance video
                </p>
              </div>

              <a href="#performances" class="flex h-11 w-11 items-center justify-center rounded-full bg-neutral-950 text-white transition hover:bg-neutral-800">
                <i class="fa-solid fa-play text-sm"></i>
              </a>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Intro Strip -->
    <section id="about" class="border-y border-neutral-100 bg-neutral-50 px-6 py-16 lg:px-10">
      <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-[0.8fr_1.2fr]">
        <div>
          <p class="text-sm uppercase tracking-[0.25em] text-neutral-400">
            About Viaan
          </p>

          <h2 class="mt-4 text-3xl font-semibold tracking-tight md:text-5xl">
            Discipline, emotion and musical curiosity.
          </h2>
        </div>

        <p class="text-lg leading-8 text-neutral-600">
          Viaan’s journey as a young musician reflects a deep interest in classical piano, performance and musical expression. From formal graded examinations to competitions and public performances, this space captures his progress, repertoire and milestones as he continues to grow as an artist.
        </p>
      </div>
    </section>

    <!-- Achievements -->
    <section id="achievements" class="px-6 py-24 lg:px-10">
      <div class="mx-auto max-w-7xl">

        <div class="mb-12 flex flex-col justify-between gap-6 md:flex-row md:items-end">
          <div>
            <p class="text-sm uppercase tracking-[0.25em] text-neutral-400">
              Achievements
            </p>

            <h2 class="mt-4 text-4xl font-semibold tracking-tight md:text-6xl">
              Milestones that mark the journey.
            </h2>
          </div>

          <p class="max-w-md text-neutral-600">
            A snapshot of examinations, competitions and special performances.
          </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">

          <div class="rounded-3xl border border-neutral-100 bg-white shadow-sm">
            <div class="p-6">
              <div class="mb-8 flex h-11 w-11 items-center justify-center rounded-full bg-neutral-100">
                <i class="fa-solid fa-award text-neutral-950"></i>
              </div>

              <p class="text-sm text-neutral-400">01</p>
              <h3 class="mt-3 text-xl font-semibold leading-7">
                ABRSM Grade 8 Piano with Merit
              </h3>
            </div>
          </div>

          <div class="rounded-3xl border border-neutral-100 bg-white shadow-sm">
            <div class="p-6">
              <div class="mb-8 flex h-11 w-11 items-center justify-center rounded-full bg-neutral-100">
                <i class="fa-solid fa-award text-neutral-950"></i>
              </div>

              <p class="text-sm text-neutral-400">02</p>
              <h3 class="mt-3 text-xl font-semibold leading-7">
                Trinity Grade 8 Drums with Merit
              </h3>
            </div>
          </div>

          <div class="rounded-3xl border border-neutral-100 bg-white shadow-sm">
            <div class="p-6">
              <div class="mb-8 flex h-11 w-11 items-center justify-center rounded-full bg-neutral-100">
                <i class="fa-solid fa-award text-neutral-950"></i>
              </div>

              <p class="text-sm text-neutral-400">03</p>
              <h3 class="mt-3 text-xl font-semibold leading-7">
                Royal Resonance International Competition Gold Medal
              </h3>
            </div>
          </div>

          <div class="rounded-3xl border border-neutral-100 bg-white shadow-sm">
            <div class="p-6">
              <div class="mb-8 flex h-11 w-11 items-center justify-center rounded-full bg-neutral-100">
                <i class="fa-solid fa-award text-neutral-950"></i>
              </div>

              <p class="text-sm text-neutral-400">04</p>
              <h3 class="mt-3 text-xl font-semibold leading-7">
                Sur Taal Competition Runner-up
              </h3>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Performances -->
    <section id="performances" class="bg-neutral-950 px-6 py-24 text-white lg:px-10">
      <div class="mx-auto max-w-7xl">
        <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr]">

          <div>
            <p class="text-sm uppercase tracking-[0.25em] text-neutral-500">
              Performances
            </p>

            <h2 class="mt-4 text-4xl font-semibold tracking-tight md:text-6xl">
              Watch the music come alive.
            </h2>

            <p class="mt-6 text-lg leading-8 text-neutral-400">
              A curated section for YouTube videos, stage performances and competition submissions.
            </p>
          </div>

          <div class="grid gap-5">

            <a href="#" class="group flex items-center justify-between rounded-3xl border border-white/10 bg-white/[0.04] p-5 transition hover:bg-white/[0.08]">
              <div class="flex items-center gap-5">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white text-neutral-950">
                  <i class="fa-solid fa-play text-sm"></i>
                </div>

                <div>
                  <h3 class="text-xl font-semibold">
                    Moonlight Sonata
                  </h3>
                  <p class="text-sm text-neutral-500">
                    Video performance
                  </p>
                </div>
              </div>

              <i class="fa-solid fa-arrow-right text-neutral-500 transition group-hover:translate-x-1 group-hover:text-white"></i>
            </a>

            <a href="#" class="group flex items-center justify-between rounded-3xl border border-white/10 bg-white/[0.04] p-5 transition hover:bg-white/[0.08]">
              <div class="flex items-center gap-5">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white text-neutral-950">
                  <i class="fa-solid fa-play text-sm"></i>
                </div>

                <div>
                  <h3 class="text-xl font-semibold">
                    Prelude &amp; Fugue in G Minor
                  </h3>
                  <p class="text-sm text-neutral-500">
                    Video performance
                  </p>
                </div>
              </div>

              <i class="fa-solid fa-arrow-right text-neutral-500 transition group-hover:translate-x-1 group-hover:text-white"></i>
            </a>

            <a href="#" class="group flex items-center justify-between rounded-3xl border border-white/10 bg-white/[0.04] p-5 transition hover:bg-white/[0.08]">
              <div class="flex items-center gap-5">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white text-neutral-950">
                  <i class="fa-solid fa-play text-sm"></i>
                </div>

                <div>
                  <h3 class="text-xl font-semibold">
                    Rustle of Spring
                  </h3>
                  <p class="text-sm text-neutral-500">
                    Video performance
                  </p>
                </div>
              </div>

              <i class="fa-solid fa-arrow-right text-neutral-500 transition group-hover:translate-x-1 group-hover:text-white"></i>
            </a>

          </div>

        </div>
      </div>
    </section>

    <!-- Gallery Preview -->
    <section id="gallery" class="px-6 py-24 lg:px-10">
      <div class="mx-auto max-w-7xl">

        <div class="mb-12 flex items-end justify-between gap-8">
          <div>
            <p class="text-sm uppercase tracking-[0.25em] text-neutral-400">
              Gallery
            </p>

            <h2 class="mt-4 text-4xl font-semibold tracking-tight md:text-6xl">
              Moments from stage and studio.
            </h2>
          </div>

          <i class="fa-solid fa-camera hidden text-4xl text-neutral-300 md:block"></i>
        </div>

        <div class="grid gap-5 md:grid-cols-3">

          <div class="aspect-[4/5] overflow-hidden rounded-[2rem] bg-neutral-100">
            <img
              src="https://images.unsplash.com/photo-1519683109079-d5f539e1542f?q=80&w=900&auto=format&fit=crop"
              alt="Piano keys"
              class="h-full w-full object-cover transition duration-500 hover:scale-105"
            />
          </div>

          <div class="aspect-[4/5] overflow-hidden rounded-[2rem] bg-neutral-100 md:mt-12">
            <img
              src="https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=900&auto=format&fit=crop"
              alt="Music studio"
              class="h-full w-full object-cover transition duration-500 hover:scale-105"
            />
          </div>

          <div class="aspect-[4/5] overflow-hidden rounded-[2rem] bg-neutral-100">
            <img
              src="https://images.unsplash.com/photo-1520523839897-bd0b52f945a0?q=80&w=900&auto=format&fit=crop"
              alt="Piano performance"
              class="h-full w-full object-cover transition duration-500 hover:scale-105"
            />
          </div>

        </div>
      </div>
    </section>

    <!-- CTA -->
    <section id="contact" class="px-6 pb-16 lg:px-10">
      <div class="mx-auto max-w-7xl rounded-[2rem] bg-neutral-100 p-8 md:p-14">

        <div class="grid gap-10 md:grid-cols-[1fr_auto] md:items-center">
          <div>
            <p class="mb-4 inline-flex items-center gap-2 text-sm uppercase tracking-[0.22em] text-neutral-500">
              <i class="fa-regular fa-calendar-days"></i>
              Contact
            </p>

            <h2 class="text-4xl font-semibold tracking-tight md:text-6xl">
              For performances, competitions and collaborations.
            </h2>

            <p class="mt-6 max-w-2xl text-lg leading-8 text-neutral-600">
              Add parent contact details, YouTube links, Instagram profile and enquiry form here.
            </p>
          </div>

          <a
            href="mailto:contact@example.com"
            class="inline-flex h-12 items-center justify-center rounded-full bg-neutral-950 px-7 text-base font-medium text-white transition hover:bg-neutral-800"
          >
            Get in Touch
            <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
          </a>
        </div>

      </div>
    </section>

  </main>

</body>
</html>