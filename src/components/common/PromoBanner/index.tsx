import styles from "./PromoBanner.module.scss";

const PromoBanner = () => {
  return (
    <article className={styles.promoBanner}>
      <small className={styles.promoBannerCaption}>
        FREE DELIVERY TO ALL LOCATIONS FOR ORDERS N5,000 AND ABOVE.
      </small>
    </article>
  );
};

export default PromoBanner;
