"use client";

import { Clock } from "lucide-react";
import { useEffect, useState } from "react";

export function JakartaClock() {
  const [time, setTime] = useState<string>("--:--");

  useEffect(() => {
    const format = () => {
      try {
        return new Intl.DateTimeFormat("id-ID", {
          timeZone: "Asia/Jakarta",
          hour: "2-digit",
          minute: "2-digit",
          hour12: false,
        }).format(new Date());
      } catch {
        return "--:--";
      }
    };

    const initTimer = setTimeout(() => setTime(format()), 0);
    const timer = setInterval(() => setTime(format()), 15000);
    return () => {
      clearTimeout(initTimer);
      clearInterval(timer);
    };
  }, []);

  return (
    <span className="hidden items-center gap-1.5 rounded-full border border-white/80 bg-white/75 px-3 py-1.5 font-mono text-[11px] font-bold text-[#24474d] shadow-sm sm:inline-flex">
      <Clock className="size-3.5 text-[#2c7e6d]" aria-hidden="true" />
      <span>{time} WIB</span>
    </span>
  );
}
