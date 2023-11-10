// REACT DEFAULTS
import { Link } from "react-router-dom";

// STYLES
import styles from "./Button.module.scss";

interface IButton {
  linkHref?: string;
  onClick?: () => void;
  lightBtn?: boolean;
  linkText: string;
  full?: boolean;
  download?: string;
  className?: string;
}

const Button = ({
  linkHref,
  onClick,
  lightBtn,
  linkText,
  full,
  download,
  className,
}: IButton) => {
  return (
    <>
      {onClick && !linkHref ? (
        <button
          onClick={onClick}
          className={`${styles.btn} ${
            lightBtn ? styles.lightBtn : styles.solidBtn
          } 
    ${full ? styles.fullWidth : ""} ${className}`}
        >
          {linkText}
        </button>
      ) : (
        <Link
          to={linkHref || ""} // Provide a default value ('') for linkHref if it's undefined
          onClick={onClick}
          className={`${styles.btn} ${
            lightBtn ? styles.lightBtn : styles.solidBtn
          }
       ${full ? styles.fullWidth : ""}`}
          download={download}
        >
          {linkText}
        </Link>
      )}
    </>
  );
};

export default Button;

// // REACT DEFAULTS
// import { Link } from 'react-router-dom'

// // STYLES
// import styles from './Button.module.scss'

// const Button = ({
//   linkHref,
//   onClick,
//   lightBtn,
//   linkText,
//   full,
//   download,
// }: IButton) => {
//   return (
//     <>
//       {onClick && !linkHref ? (
//         <button
//           onClick={onClick}
//           className={`${styles.btn} ${
//             lightBtn ? styles.lightBtn : styles.solidBtn
//           }
//     ${full ? styles.fullWidth : ''}`}>
//           {linkText}
//         </button>
//       ) : (
//         <Link
//           to={linkHref}
//           onClick={onClick}
//           className={`${styles.btn} ${
//             lightBtn ? styles.lightBtn : styles.solidBtn
//           }
//        ${full ? styles.fullWidth : ''}`}
//           download={download}>
//           {linkText}
//         </Link>
//       )}
//     </>
//   )
// }

// export default Button
