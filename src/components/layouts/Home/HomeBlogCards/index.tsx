// COMPONENTS
import SectionHeader from "../SectionHeader";
import { BLOG_DATA } from "../utils";

// IMAGES & ICONS
import { VscArrowRight } from "react-icons/vsc";

// STYLES
import styles from "./HomeBlogCards.module.scss";
import { Link } from "react-router-dom";

const HomeBlogCards = () => {
  return (
    <section className={`container ${styles.homeBlogCards}`}>
      <SectionHeader
        title="Latest"
        caption="News"
        linkText="Read More"
        LinkHref="/blog"
      />

      <div className={styles.blogCardsContainer}>
        {BLOG_DATA.map((blog) => (
          <article className={styles.blogCardItem} key={blog.blogImgUrl}>
            <figure className={styles.blogCardBody}>
              <div className={styles.overflowHidden}>
                <img
                  className={styles.blogCardImage}
                  src={blog.blogImgUrl}
                  alt={blog.blogTitle}
                  loading="eager"
                />
              </div>

              <figcaption className={styles.blogCardTitle}>
                {blog.blogTitle}
              </figcaption>
              <p className={styles.blogCardText}>{blog.blogText}</p>

              <div className={styles.blogCardFooter}>
                <small className={styles.blogCardDate}>{blog.blogDate}</small>
                <Link to={blog.blogLinkHref} className={styles.blogCardBtn}>
                  <span>Read More</span>
                  <VscArrowRight className={styles.blogCardBtnIcon} />
                </Link>
              </div>
            </figure>
          </article>
        ))}
      </div>
    </section>
  );
};

export default HomeBlogCards;
