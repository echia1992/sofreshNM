import Button from "../../../common/Button";
import styles from "./SuperComboBanner.module.scss";
// import SuperComboMeal from "../../../../assests/images/HomePage/super-combo-meal-plan.png";
import { BannerProps } from "../HeroBanner";
import { Oval } from "react-loader-spinner";
import TakeCharge from "../../../../assests/images/HomePage/sofresh-take-charge.webp";
// import SuperComboMeal from '../../../../assests/images/HomePage/super-combo-meal-plan__.webp'

const SuperComboBanner = ({ heroSection, isLoading }: BannerProps) => {
  return (
    <section className={styles.superComboBanner}>
      {isLoading ? (
        <div className="w-full flex items-center justify-center py-[250px]">
          <Oval wrapperClass="ml-2" height={50} width={50} strokeWidth={5} />
        </div>
      ) : (
        <div className={`container ${styles.superComboContainer}`}>
          <article className={styles.superComboArticle}>
            {heroSection?.text ? (
              <h2 className={styles.superComboArticleTitle}>
                {heroSection?.text}
              </h2>
            ) : (
              <h2 className={styles.superComboArticleTitle}>
                Take Charge of Your Health & Wellness with So Fresh Meal Plans!
              </h2>
            )}

            {heroSection?.sub_text ? (
              <p className={styles.superComboArticleText}>
                {heroSection?.sub_text}
              </p>
            ) : (
              <p className={styles.superComboArticleText}>
                Transform your lifestyle with our expertly crafted meal and
                detox plans, designed to nourish, energize, and support your
                health goals. Whether you’re cleansing, boosting your energy, or
                committing to healthier choices, we make it easy and enjoyable
                to stay on track. <br />
                For over 15 years, So Fresh has been a trusted partner in
                healthy living.
              </p>
            )}

            <p className={styles.superComboArticleSubText}>
              {/* Order now for delivery or pickup */}
              Your health journey starts now — order your plan today and embrace a
              healthier, happier you!
            </p>
            {/* <p className={styles.superComboArticleText}>
            Thrill your taste buds, while you nourish your body, with our
            incredibly delicious SUPER COMBO OFFERS! Relish the best of fresh,
            Nutrient-rich and healthy Meals in one Offer!
          </p> */}
            {/* <p className={styles.superComboArticleSubText}>
            3 TIMES FRESHER! 3 TIMES HEALTHIER!
          </p> */}

            <div className={styles.btnContainer}>
              <Button
                // linkHref="https://chowdeck.com/store/tag/so-fresh?page=tags"
                linkHref="https://mealplan.sofreshng.com/"
                linkText="Order Now"
              />
              {/* <Button linkHref='/meal-plans' linkText='Order Now' /> */}
            </div>
          </article>

          <figure
            className={`${styles.superComboImageContainer} w-full flex items-center justify-end`}
          >
            <img
              className={styles.superComboImage}
              src={
                !isLoading && heroSection?.image_url
                  ? heroSection?.image_url
                  : TakeCharge
              }
              alt="Super Combo Meal Plans"
              loading="eager"
            />
          </figure>
        </div>
      )}
    </section>
  );
};

export default SuperComboBanner;
