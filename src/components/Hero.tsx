import Image from "next/image";
import Link from "next/link";
import { parish } from "@/config/parish";

export function Hero() {
  return (
    <section className="relative min-h-[100svh] overflow-hidden bg-forest-deep text-white">
      <div className="absolute inset-0">
        <Image
          src="/images/hero-church.jpg"
          alt="Sacred interior of a Catholic church with warm light"
          fill
          priority
          sizes="100vw"
          className="hero-media object-cover object-center"
        />
        <div
          className="absolute inset-0 bg-gradient-to-r from-forest-deep/88 via-forest-deep/55 to-forest-deep/30"
          aria-hidden
        />
        <div
          className="absolute inset-0 bg-gradient-to-t from-forest-deep/70 via-transparent to-forest-deep/35"
          aria-hidden
        />
      </div>

      <div className="relative mx-auto flex min-h-[100svh] max-w-7xl flex-col justify-end px-5 pb-16 pt-32 md:justify-center md:px-8 md:pb-24 md:pt-28">
        <div className="max-w-2xl">
          <p className="mb-4 text-xs font-semibold uppercase tracking-[0.22em] text-gold-soft md:text-sm">
            Diocese of {parish.diocese} · {parish.city}, Nigeria
          </p>
          <h1 className="font-display text-4xl leading-[1.08] text-white sm:text-5xl md:text-6xl lg:text-7xl">
            {parish.name}
          </h1>
          <p className="mt-5 max-w-xl text-base leading-relaxed text-stone/90 md:text-lg">
            {parish.tagline}. Join us for Mass, sacraments, and community life
            rooted in faith, hope, and charity.
          </p>
          <div className="mt-8 flex flex-wrap gap-3">
            <Link href="/mass-times" className="btn-primary">
              Mass Times
            </Link>
            <Link href="/about" className="btn-ghost">
              Our Parish
            </Link>
          </div>
        </div>
      </div>
    </section>
  );
}
