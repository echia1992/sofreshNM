// REACT DEFAULTS
import { useRef } from "react";
import { useQuery } from "@tanstack/react-query";

// LIBs & UTILs
import { getFavouriteproducts } from "../../../../lib/handlers/productHandler";

// COMPONENTS
import Carousel from "react-elastic-carousel";
import { VscArrowLeft, VscArrowRight } from "react-icons/vsc";
import { Oval } from "react-loader-spinner";
import Card from "../../../common/Card";

// STYLES
import styles from "./CustomersFavourite.module.scss";

const CustomersFavourite = () => {
  const carouselRef = useRef(null);

  // GET FAVOURITE PRODUCTS DATA TO DISPLAY ON CAROUSEL
  const {
    data: favouriteProductsData,
    isLoading: loadingFavouriteProductsData,
  } = useQuery(["favourite-products"], () => getFavouriteproducts());

  // CAROUSEL BREAKPOINTS
  const breakPoints = [
    { width: 1, itemsToShow: 1 },
    { width: 425, itemsToShow: 1 },
    { width: 550, itemsToShow: 2 },
    { width: 768, itemsToShow: 3 },
    { width: 1020, itemsToShow: 4 },
    { width: 1150, itemsToShow: 4 },
  ];

  const handlePrevClick = () => {
    carouselRef.current?.slidePrev();
  };

  const handleNextClick = () => {
    carouselRef.current?.slideNext();
  };

  return (
    <section className={styles.customersFavourite}>
      <article className={`container ${styles.customersFavouriteHeader}`}>
        <h2 className={styles.customersFavouriteTitle}>
          Customers' <span className={styles.brandColor}>Favourites</span>
        </h2>

        <div className={styles.customersFavouriteCarouselControls}>
          <button
            onClick={handlePrevClick}
            className={`${styles.carouselControls} ${styles.carouselPrev}`}
          >
            <VscArrowLeft />
          </button>

          <button
            onClick={handleNextClick}
            className={`${styles.carouselControls} ${styles.carouselNext}`}
          >
            <VscArrowRight />
          </button>
        </div>
      </article>

      <Carousel
        ref={carouselRef}
        enableAutoPlay
        autoPlaySpeed={3500}
        easing="ease-in"
        tiltEasing="fowards"
        breakPoints={breakPoints}
        onChange={(currentItem) =>
          currentItem.item.className.includes("lastCarouselItem")
            ? setTimeout(() => {
                carouselRef?.current?.goTo(0);
                // console.log('SWITCHED')
              }, 7000)
            : ""
        }
        className={`container ${styles.CustomersFavouriteCarousel}`}
      >
        {loadingFavouriteProductsData ? (
          <div className="w-full flex align-middle justify-center my-32">
            <Oval wrapperClass="ml-2" height={50} width={50} strokeWidth={5} />
          </div>
        ) : (
          favouriteProductsData &&
          favouriteProductsData?.map((favouriteProduct, index) => (
            <Card
              key={favouriteProduct.product_id}
              maxWidth={"100%"}
              width={"300px"}
              bigScreensImageUrl={favouriteProduct.product.image[0]}
              smallScreensImageUrl={favouriteProduct.product.image[0]}
              cardBadge={favouriteProduct.product.slug}
              cardTitle={favouriteProduct.product.name}
              cardDescription={favouriteProduct.product.description}
              cardCaption={favouriteProduct.product.price}
              itemLink={`https://chowdeck.com/store/tag/so-fresh?page=tags`}
              // itemLink={'/menu'}
              btnText={"Order Now"}
              className={`
                /* YOU MUST INCLUDE THIS CLASSNAME TO RESTART THE CAROUSEL AUTO_SCROLL */
                ${
                  index === favouriteProductsData?.length - 4
                    ? "lastCarouselItem"
                    : ""
                }`}
            />
          ))
        )}
      </Carousel>
    </section>
  );
};

export default CustomersFavourite;
