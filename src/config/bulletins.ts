/**
 * Parish bulletin PDF list.
 * Add a new entry (and drop the PDF under public/bulletins/) to publish
 * another download — no page redesign required.
 */
export type Bulletin = {
  /** Display title shown on /bulletins */
  title: string;
  /** ISO date (YYYY-MM-DD) used for sorting and accessible labels */
  date: string;
  /** Human-readable date label (e.g. "23 November 2025") */
  dateLabel: string;
  /** Public URL under /public — e.g. "/bulletins/bulletin-2025-11-23.pdf" */
  pdfPath: string;
  /** Optional one-line summary */
  summary?: string;
};

/**
 * Newest first. Staff: copy a PDF into `public/bulletins/`, then append
 * an object here with title, date, dateLabel, and pdfPath.
 */
export const bulletins: Bulletin[] = [
  {
    title: "Christ the King Sunday",
    date: "2025-11-23",
    dateLabel: "23 November 2025",
    pdfPath: "/bulletins/bulletin-2025-11-23.pdf",
    summary: "Weekly parish bulletin — placeholder sample PDF.",
  },
  {
    title: "33rd Sunday in Ordinary Time",
    date: "2025-11-16",
    dateLabel: "16 November 2025",
    pdfPath: "/bulletins/bulletin-2025-11-16.pdf",
    summary: "Weekly parish bulletin — placeholder sample PDF.",
  },
];
