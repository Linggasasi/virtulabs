interface VlSubjectIconProps {
  subject?: string;
  className?: string;
}

export function VlSubjectIcon({
  subject = "physics",
  className = "size-4",
}: VlSubjectIconProps) {
  const s = subject.toLowerCase();
  const iconClass =
    s === "fisika" || s === "physics"
      ? "icon-[hugeicons--atom-01]"
      : s === "kimia" || s === "chemistry"
        ? "icon-[hugeicons--flask-conical]"
        : s === "biologi" || s === "biology"
          ? "icon-[hugeicons--dna-01]"
          : "icon-[hugeicons--flash]";

  return (
    <span
      className={`inline-block ${className} ${iconClass}`}
      aria-hidden="true"
    />
  );
}
