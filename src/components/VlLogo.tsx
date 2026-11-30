import { useId, type SVGProps } from "react";

interface VlLogoProps extends SVGProps<SVGSVGElement> {
  variant?: "icon" | "badge" | "orbit";
}

export function VlLogo({
  variant = "icon",
  className = "size-6",
  ...props
}: VlLogoProps) {
  const uid = useId().replace(/:/g, "");

  if (variant === "badge") {
    return (
      <svg
        viewBox="0 0 120 120"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        className={className}
        aria-hidden="true"
        {...props}
      >
        <defs>
          <clipPath id={`${uid}-flask`}>
            <path d="M53.5 43.5V54L41.2 76.2C39.8 78.7 41.6 81.8 44.5 81.8H75.5C78.4 81.8 80.2 78.7 78.8 76.2L66.5 54V43.5H53.5Z" />
          </clipPath>
        </defs>
        <circle cx="60" cy="60" r="57" fill="#FFFFFF" />
        <circle cx="60" cy="60" r="55.5" stroke="#133856" strokeWidth="3.2" />
        <g transform="translate(60 60) scale(1.36) translate(-60 -58)">
          <g clipPath={`url(#${uid}-flask)`}>
            <rect x="38" y="62.5" width="44" height="22" fill="#278B89" />
          </g>
          <g clipPath={`url(#${uid}-flask)`}>
            <path
              d="M51 82.5C51 75.5 69 73 69 65.5C69 60.5 54 58.5 54 54.5"
              stroke="#FFFFFF"
              strokeWidth="4.4"
              strokeLinecap="round"
            />
            <path
              d="M69 82.5C69 75.5 51 73 51 65.5C51 60.5 66 58.5 66 54.5"
              stroke="#FFFFFF"
              strokeWidth="4.4"
              strokeLinecap="round"
            />
            <path
              d="M53.5 78.5H66.5M54 71.5H66M54.5 64.5H65.5M56 58.5H64"
              stroke="#FFFFFF"
              strokeWidth="2.4"
              strokeLinecap="round"
            />
            <path
              d="M51 82.5C51 75.5 69 73 69 65.5C69 60.5 54 58.5 54 54.5"
              stroke="#133856"
              strokeWidth="2.1"
              strokeLinecap="round"
            />
            <path
              d="M69 82.5C69 75.5 51 73 51 65.5C51 60.5 66 58.5 66 54.5"
              stroke="#133856"
              strokeWidth="2.1"
              strokeLinecap="round"
            />
          </g>
          <path
            d="M53.5 43.5V54L41.2 76.2C39.8 78.7 41.6 81.8 44.5 81.8H75.5C78.4 81.8 80.2 78.7 78.8 76.2L66.5 54V43.5"
            stroke="#133856"
            strokeWidth="2.8"
            strokeLinecap="round"
            strokeLinejoin="round"
          />
          <rect
            x="50.5"
            y="38.5"
            width="19"
            height="5"
            rx="2.5"
            fill="#FFFFFF"
            stroke="#133856"
            strokeWidth="2.6"
          />
          <circle cx="61.5" cy="49.5" r="2.1" fill="#278B89" />
          <circle cx="57.5" cy="53.5" r="1.4" fill="#278B89" />
          <circle cx="62" cy="31.5" r="2.5" fill="#278B89" />
          <circle cx="57" cy="34.5" r="1.5" fill="#278B89" />
        </g>
      </svg>
    );
  }

  if (variant === "orbit") {
    return (
      <svg
        viewBox="0 0 32 32"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        className={className}
        aria-hidden="true"
        {...props}
      >
        <ellipse
          cx="16"
          cy="17.5"
          rx="11.5"
          ry="4.5"
          transform="rotate(-24 16 17.5)"
          stroke="currentColor"
          strokeWidth="1.5"
          strokeOpacity="0.45"
        />
        <path
          d="M12.5 5H19.5M13.5 5V10.8L7.3 21.8C6.4 23.4 7.6 25.5 9.5 25.5H22.5C24.4 25.5 25.6 23.4 24.7 21.8L18.5 10.8V5"
          stroke="currentColor"
          strokeWidth="2"
          strokeLinecap="round"
          strokeLinejoin="round"
        />
        <path
          d="M9.6 19.6C11.7 18.6 13.8 20.6 16 19.6C18.2 18.6 20.3 20.6 22.4 19.6L23.5 21.7C24 22.6 23.3 23.7 22.3 23.7H9.7C8.7 23.7 8 22.6 8.5 21.7L9.6 19.6Z"
          fill="currentColor"
          fillOpacity="0.28"
        />
        <circle cx="14.2" cy="16.4" r="1.15" fill="currentColor" />
        <circle cx="18" cy="14.2" r="0.95" fill="currentColor" />
        <circle cx="25.8" cy="13.2" r="1.4" fill="currentColor" />
      </svg>
    );
  }

  return (
    <svg
      viewBox="0 0 64 64"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      className={className}
      aria-hidden="true"
      {...props}
    >
      <defs>
        <clipPath id={`${uid}-mini`}>
          <path d="M25.5 18.5V29L13.2 51.2C11.8 53.7 13.6 56.8 16.5 56.8H47.5C50.4 56.8 52.2 53.7 50.8 51.2L38.5 29V18.5H25.5Z" />
        </clipPath>
      </defs>
      <g clipPath={`url(#${uid}-mini)`}>
        <rect x="10" y="37.5" width="44" height="22" fill="#278B89" />
        <path
          d="M23 57.5C23 50.5 41 48 41 40.5C41 35.5 26 33.5 26 29.5"
          stroke="#FFFFFF"
          strokeWidth="4.4"
          strokeLinecap="round"
        />
        <path
          d="M41 57.5C41 50.5 23 48 23 40.5C23 35.5 38 33.5 38 29.5"
          stroke="#FFFFFF"
          strokeWidth="4.4"
          strokeLinecap="round"
        />
        <path
          d="M25.5 53.5H38.5M26 46.5H38M26.5 39.5H37.5"
          stroke="#FFFFFF"
          strokeWidth="2.4"
          strokeLinecap="round"
        />
        <path
          d="M23 57.5C23 50.5 41 48 41 40.5C41 35.5 26 33.5 26 29.5"
          stroke="#133856"
          strokeWidth="2.1"
          strokeLinecap="round"
        />
        <path
          d="M41 57.5C41 50.5 23 48 23 40.5C23 35.5 38 33.5 38 29.5"
          stroke="#133856"
          strokeWidth="2.1"
          strokeLinecap="round"
        />
      </g>
      <path
        d="M25.5 18.5V29L13.2 51.2C11.8 53.7 13.6 56.8 16.5 56.8H47.5C50.4 56.8 52.2 53.7 50.8 51.2L38.5 29V18.5"
        stroke="#133856"
        strokeWidth="2.8"
        strokeLinecap="round"
        strokeLinejoin="round"
      />
      <rect
        x="22.5"
        y="13.5"
        width="19"
        height="5"
        rx="2.5"
        fill="#FFFFFF"
        stroke="#133856"
        strokeWidth="2.6"
      />
      <circle cx="33.5" cy="24.5" r="2" fill="#278B89" />
      <circle cx="34" cy="7.5" r="2.4" fill="#278B89" />
      <circle cx="29" cy="10.2" r="1.4" fill="#278B89" />
    </svg>
  );
}
