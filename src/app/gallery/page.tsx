import type { Metadata } from "next";
import Image from "next/image";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Gallery",
  description: `Photos from parish life at ${parish.name}.`,
};

const photos = [
  {
    src: "/images/gallery-1.jpg",
    alt: "Church architecture bathed in soft light",
  },
  {
    src: "/images/gallery-2.jpg",
    alt: "Dawn light over a peaceful landscape",
  },
  {
    src: "/images/gallery-3.jpg",
    alt: "Mountain horizon suggesting pilgrimage and hope",
  },
  {
    src: "/images/gallery-4.jpg",
    alt: "Quiet portrait atmosphere for parish story placeholders",
  },
  {
    src: "/images/hero-church.jpg",
    alt: "Sacred interior of a Catholic church",
  },
  {
    src: "/images/about-parish.jpg",
    alt: "Candlelight in a sacred space",
  },
];

export default function GalleryPage() {
  return (
    <>
      <PageHero
        title="Gallery"
        subtitle="Glimpses of worship, community, and sacred space. Replace with your parish photos."
      />

      <section className="mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-20">
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          {photos.map((photo) => (
            <figure
              key={photo.src + photo.alt}
              className="relative aspect-[4/3] overflow-hidden bg-stone-mid"
            >
              <Image
                src={photo.src}
                alt={photo.alt}
                fill
                sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
                className="object-cover transition-transform duration-700 hover:scale-105"
              />
            </figure>
          ))}
        </div>
      </section>
    </>
  );
}
