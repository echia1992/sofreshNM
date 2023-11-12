import styles from "./PromoBanner.module.scss";

const PromoBanner = () => {
  return (
    <article className={styles.promoBanner}>
      <small className={styles.promoBannerCaption}>
        HELLO FRESH FAM! FREE DELIVERY TO ALL LOCATIONS TILL 17TH NOVEMBER!
      </small>
    </article>
  );
};

export default PromoBanner;
