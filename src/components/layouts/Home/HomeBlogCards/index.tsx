// COMPONENTS
import SectionHeader from '../SectionHeader'
import parse from 'html-react-parser'
// import { BLOG_DATA } from '../utils'

// IMAGES & ICONS
import { VscArrowRight } from 'react-icons/vsc'

// STYLES
import styles from './HomeBlogCards.module.scss'
import { Link } from 'react-router-dom'
import { useQuery } from '@tanstack/react-query'
import { getLatestBlogs } from '../../../../lib/handlers/blogs'

const HomeBlogCards = () => {
  const { data: blogsData, isLoading: isBlogsDataLoading } = useQuery(
    ['blogs'],
    () => getLatestBlogs()
  )

  return (
    <section className={`container ${styles.homeBlogCards}`}>
      {!isBlogsDataLoading && blogsData && blogsData?.length > 0 && (
        <SectionHeader
          title='Latest'
          caption='News'
          linkText='Read More'
          LinkHref='/blogs'
        />
      )}

      <div className={styles.blogCardsContainer}>
        {!isBlogsDataLoading &&
          blogsData &&
          blogsData.map(blog => (
            <article className={styles.blogCardItem} key={blog.slug}>
              <figure className={styles.blogCardBody}>
                <div className={styles.overflowHidden}>
                  <img
                    className={styles.blogCardImage}
                    src={blog.images[0]}
                    alt={blog.title}
                    loading='eager'
                  />
                </div>

                <figcaption className='w-100 flex flex-col gap-5'>
                  <span
                    className={`${styles.blogCardTitle} line-clamp-1 text-elipsis`}>
                    {blog.title}
                  </span>

                  <div
                    className={`${styles.blogCardText} line-clamp-3 text-elipsis`}>
                    {parse(blog.article)}
                  </div>
                </figcaption>

                <div className={styles.blogCardFooter}>
                  <small className={styles.blogCardDate}>
                    {blog.created_at}
                  </small>
                  <Link
                    to={`/blogs/${blog.slug}`}
                    className={styles.blogCardBtn}>
                    <span>Read More</span>
                    <VscArrowRight className={styles.blogCardBtnIcon} />
                  </Link>
                </div>
              </figure>
            </article>
          ))}
      </div>
    </section>
  )
}

export default HomeBlogCards
