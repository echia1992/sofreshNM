// REACT DEFAULTS
import { Link } from "react-router-dom";

// COMPONENTS, LIBs & UTILs
import { scrollToTop } from "../../../lib/utlis/helper";
import { FaFacebookF, FaTwitter, FaInstagram } from "react-icons/fa";

// STYLES
import styles from "./Footer.module.scss";

const Footer = () => {
  return (
    <footer className={styles.footerContainer}>
      <div className={`container ${styles.footer}`}>
        <div className={styles.footerSocialsContainer}>
          <div className={styles.footerSocials}>
            <div className={styles.footerSocialIcons}>
              <FaFacebookF />
            </div>
            <div className={styles.footerSocialIcons}>
              <FaTwitter />
            </div>
            <div className={styles.footerSocialIcons}>
              <FaInstagram />
            </div>
          </div>
          <small className={styles.footerCopyright}>
            SoFresh Neighbourhood Market &copy; {new Date().getFullYear()}.
          </small>
        </div>

        <div className={styles.footerLinksContainer}>
          <div className={styles.footerCategory}>
            <h5 className={styles.footerCategoryTitle}>Company</h5>

            <ul className={styles.footerLinks}>
              <li className={styles.footerLink}>
                <Link
                  className={styles.footerLinkItem}
                  onClick={() => scrollToTop()}
                  to="/about-us"
                >
                  The So Fresh Story
                </Link>
              </li>
            </ul>
          </div>

          <div className={styles.footerCategory}>
            <h5 className={styles.footerCategoryTitle}>Policies</h5>

            <ul className={styles.footerLinks}>
              <li className={styles.footerLink}>
                <Link
                  className={styles.footerLinkItem}
                  onClick={() => scrollToTop()}
                  to="/return-policy"
                >
                  Return Policy
                </Link>
              </li>
              <li className={styles.footerLink}>
                <Link
                  className={styles.footerLinkItem}
                  onClick={() => scrollToTop()}
                  to="/privacy-policy"
                >
                  Privacy Policy
                </Link>
              </li>
            </ul>
          </div>

          <div className={styles.footerCategory}>
            <h5 className={styles.footerCategoryTitle}>Support</h5>

            <ul className={styles.footerLinks}>
              <li className={styles.footerLink}>
                <Link
                  className={styles.footerLinkItem}
                  onClick={() => scrollToTop()}
                  to="/contact-us"
                >
                  Contact Us
                </Link>
              </li>
              <li className={styles.footerLink}>
                <Link
                  className={styles.footerLinkItem}
                  onClick={() => scrollToTop()}
                  to="/locations"
                >
                  Locations
                </Link>
              </li>
            </ul>
          </div>

          <div className={styles.footerCategory}>
            <h5 className={styles.footerCategoryTitle}>Media</h5>

            <ul className={styles.footerLinks}>
              <li className={styles.footerLink}>
                <Link
                  className={styles.footerLinkItem}
                  onClick={() => scrollToTop()}
                  to="/blog"
                >
                  Blog
                </Link>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
