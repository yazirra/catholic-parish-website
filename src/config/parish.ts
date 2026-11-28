/**
 * Central parish branding & content config.
 * Swap parish name, motto, logo, contact, and mass times here —
 * most pages read from this single module.
 */
export const parish = {
  name: "St. [Parish Name] Catholic Church",
  shortName: "St. [Parish Name]",
  motto: "[Parish Motto TBD]",
  tagline: "A welcoming Catholic community in Nigeria",
  city: "[City]",
  state: "[State]",
  diocese: "[Diocese TBD]",
  country: "Nigeria",
  logoPath: "/branding/logo.svg",
  logoAlt: "St. [Parish Name] Catholic Church logo",
  email: "parish@[parish-name].org.ng",
  phone: "+234 [XXX] [XXX] [XXXX]",
  address: {
    line1: "[Street Address]",
    line2: "[City], [State]",
    country: "Nigeria",
  },
  social: {
    facebook: "#",
    youtube: "#",
    instagram: "#",
  },
  massTimes: [
    {
      day: "Sunday",
      services: [
        { time: "6:30 AM", name: "First Mass" },
        { time: "8:00 AM", name: "Second Mass" },
        { time: "10:00 AM", name: "Solemn Mass" },
        { time: "5:00 PM", name: "Evening Mass" },
      ],
    },
    {
      day: "Weekdays (Mon–Fri)",
      services: [
        { time: "6:30 AM", name: "Morning Mass" },
        { time: "6:00 PM", name: "Evening Mass" },
      ],
    },
    {
      day: "Saturday",
      services: [
        { time: "7:00 AM", name: "Morning Mass" },
        { time: "6:00 PM", name: "Vigil Mass" },
      ],
    },
  ],
  confession: "Saturdays 4:00–5:30 PM, and by appointment",
  officeHours: "Monday–Friday, 9:00 AM – 4:00 PM",
  pastor: "Rev. Fr. [Pastor Name]",
  established: "[Year]",
} as const;

export type ParishConfig = typeof parish;

export const navLinks = [
  { href: "/", label: "Home" },
  { href: "/about", label: "About" },
  { href: "/mass-times", label: "Mass Times" },
  { href: "/sacraments", label: "Sacraments" },
  { href: "/ministries", label: "Ministries" },
  { href: "/events", label: "Events" },
  { href: "/bulletins", label: "Bulletins" },
  { href: "/gallery", label: "Gallery" },
  { href: "/contact", label: "Contact" },
  { href: "/donate", label: "Give" },
] as const;
