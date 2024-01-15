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
  smallPaddingInline?: boolean;
  className?: string;
}

const Button = ({
  linkHref,
  onClick,
  lightBtn,
  linkText,
  full,
  download,
  smallPaddingInline,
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
    ${full ? styles.fullWidth : ""} ${className} ${
      smallPaddingInline ? styles.smallPaddingInline : ""
    }`}>
          {linkText}
        </button>
      ) : (
        <Link
          to={linkHref || "/"}
          onClick={onClick}
          className={`${styles.btn} ${
            lightBtn ? styles.lightBtn : styles.solidBtn
          }
       ${full ? styles.fullWidth : ""} ${
         smallPaddingInline ? styles.smallPaddingInline : ""
       }`}
          download={download}
          target={download && "_blank"}
          rel={download && "noopener noreferrer"}>
          {linkText}
        </Link>
      )}
    </>
  );
};

export default Button;
