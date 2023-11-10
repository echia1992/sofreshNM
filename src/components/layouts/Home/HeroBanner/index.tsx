import { useState } from "react";

// COMPONENTS & IMAGES
import Modal from "../../../common/Modal";
import Button from "../../../common/Button";
// import HeroBannerImage from '../../../../assests/images/HomePage/heroBanner.png'
import HeroBannerImage from "../../../../assests/images/HomePage/heroBanner__.webp";

// STYLES
import styles from "./HeroBanner.module.scss";

const HeroBanner = () => {
  const [isFulfilmentModalOpen, setIsFulfilmentModalOpen] = useState(false);
  const handleOpenFulfilmentModal = () => {
    setIsFulfilmentModalOpen((prev) => !prev);
  };

  return (
    <>
      <header className={`${styles.homeHeroBanner}`}>
        <div className={`xxl:container px-0 ${styles.homeHeroBannerContainer}`}>
          <img
            className={styles.homeHeroImage}
            src={HeroBannerImage}
            alt="hero banner"
            loading="eager"
          />
          <article className={`container ${styles.heading}`}>
            <div className={styles.captionOverflow}>
              <h1 className={`${styles.slideUp} ${styles.homeHeroCaption}`}>
                More Than Food.
              </h1>
            </div>
            <div className={styles.captionOverflow}>
              <h1 className={`${styles.slideUp} ${styles.homeHeroCaption}`}>
                It's A Lifestyle
              </h1>
            </div>
            {/* <div className={styles.captionOverflow}>
              <h1
                className={`${styles.slideUp} ${styles.homeHeroCaption} ${styles.lastCaption}`}>
                with Sofresh
              </h1>
            </div> */}

            <div className="mt-4 lg:mt-16">
              <Button
                // linkHref='https://chowdeck.com/store/tag/so-fresh?page=tags'
                linkText="Order Now"
                onClick={handleOpenFulfilmentModal}
              />
              {/* <Button linkHref='/menu' linkText='Order Now' /> */}
            </div>
          </article>
        </div>
      </header>

      {isFulfilmentModalOpen && (
        <Modal
          isOpen={isFulfilmentModalOpen}
          onClose={() => setIsFulfilmentModalOpen(false)}
          width={`max-w-[350px]`}
          displayCloseIcon
        >
          <div className="w-full flex flex-col items-center justify-center gap-12">
            <h4 className="text-lg">Select Delivery Type</h4>

            <div className="w-full flex items-center justify-center gap-8">
              <Button
                linkHref="https://chowdeck.com/store/tag/so-fresh?page=tags"
                linkText="Delivery"
              />

              <Button
                linkHref="https://api.whatsapp.com/send/?phone=2348062868430&text&type=phone_number&app_absent=0"
                linkText="Pick Up"
                lightBtn
              />
            </div>
          </div>
        </Modal>
      )}
    </>
  );
};

export default HeroBanner;
