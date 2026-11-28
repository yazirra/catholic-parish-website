type PageHeroProps = {
  title: string;
  subtitle?: string;
};

export function PageHero({ title, subtitle }: PageHeroProps) {
  return (
    <section className="relative overflow-hidden bg-forest-deep text-white">
      <div
        className="absolute inset-0 opacity-40"
        style={{
          background:
            "radial-gradient(ellipse 60% 80% at 80% 20%, rgba(201,162,39,0.35), transparent 55%), linear-gradient(135deg, #0c2419 0%, #143528 55%, #1b4635 100%)",
        }}
        aria-hidden
      />
      <div className="relative mx-auto max-w-7xl px-5 pb-14 pt-32 md:px-8 md:pb-16 md:pt-36">
        <h1 className="font-display text-4xl md:text-5xl lg:text-6xl">{title}</h1>
        {subtitle ? (
          <p className="mt-4 max-w-2xl text-base text-stone-mid md:text-lg">
            {subtitle}
          </p>
        ) : null}
        <div className="section-rule" />
      </div>
    </section>
  );
}
