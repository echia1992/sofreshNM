// REACT DEFAULTS
import { useEffect, useState, useContext, useCallback } from "react";
import { NavLink, Link, useNavigate, useLocation } from "react-router-dom";
import { useQuery } from "@tanstack/react-query";

// COMPONENTS, LIBs & UTILs
import Button from "../../common/Button";
import { AuthContext } from "../../../context/AppContext";
import { OrderContext } from "../../../context/OrderContext";
// import { getStores } from '../../../lib/handlers/storeHandler'
import { getPlans } from "../../../lib/handlers/productHandler";
import { scrollToTop, sortFn } from "../../../lib/utlis/helper";

// IMAGES & ICONS
import Logo from "../../../assests/images/sofreshLogo__.png";
// import Logo from '../../../assests/images/sofreshLogo.png'
import userAvatar from "../../../assests/images/userAvatar.jpg";
import { VscMenu, VscClose } from "react-icons/vsc";
import { FiSearch, FiChevronDown } from "react-icons/fi";
import { MdShoppingCart } from "react-icons/md";

// STYLES
import styles from "./NavBar.module.scss";
import Modal from "../../common/Modal";

// type StoreDataProps = {
//   id: number
//   name: string
//   slug: string
// }

// type StoresData = StoreDataProps[]

// interface EmptyCart {
//   products: []
//   plans: []
// }

const Navbar = () => {
  const { user, handleAuthState } = useContext(AuthContext);
  const { cartState } = useContext(OrderContext);
  // const { cartState, dispatch } = useContext(OrderContext)
  const location = useLocation();
  const navigate = useNavigate();

  const [isFulfilmentModalOpen, setIsFulfilmentModalOpen] = useState(false);
  const handleOpenFulfilmentModal = () => {
    setIsFulfilmentModalOpen((prev) => !prev);
  };

  // const handleSelectStore = () => {
  //   const cartState: EmptyCart = {
  //     products: [],
  //     plans: [],
  //   }

  //   dispatch({
  //     type: 'DELETE_ALL_ITEMS_IN_CART',
  //     payload: cartState,
  //   })
  //   scrollToTop()

  //   const EndsWith_3000: boolean = window.location.href.endsWith('3000')
  //   const EndsWith_3000Slash: boolean = window.location.href.endsWith('3000/')
  //   const EndsWith_com: boolean = window.location.href.endsWith('.com')
  //   const EndsWith_com_Slash: boolean = window.location.href.endsWith('.com/')
  //   const EndsWith_app: boolean = window.location.href.endsWith('.app')
  //   const EndsWith_app_Slash: boolean = window.location.href.endsWith('.app/')

  //   if (
  //     EndsWith_3000 ||
  //     EndsWith_3000Slash ||
  //     EndsWith_com ||
  //     EndsWith_com_Slash ||
  //     EndsWith_app ||
  //     EndsWith_app_Slash
  //   ) {
  //     window.location.reload()
  //   } else {
  //     navigate('/')
  //     scrollToTop()
  //   }
  //   scrollToTop()
  // }

  // const handleChangeStore = () => {
  //   const isStoreAvailable = localStorage.getItem('soFreshStore')

  //   if (isStoreAvailable) {
  //     localStorage.removeItem('soFreshStore')
  //     localStorage.removeItem('cart')
  //     localStorage.setItem('cart', JSON.stringify(cartState))
  //     navigate('/')
  //     scrollToTop()
  //   } else {
  //     handleSelectStore()
  //   }
  // }

  // // GET STORE DATA
  // const { data: storesData, isLoading: isStoresDataLoading } = useQuery(
  //   ['stores'],
  //   () => getStores()
  // )

  // const getStoreSlugById = (
  //   stores: StoresData,
  //   storeID: number | null
  // ): string | undefined => {
  //   const foundStore = stores?.find(store => store.id === storeID)
  //   return foundStore ? foundStore.slug : undefined
  // }

  // // GET STORE ID
  // const getSelectedStore = localStorage.getItem('soFreshStore')
  // const selectedStore = getSelectedStore
  //   ? JSON.parse(getSelectedStore)?.id
  //   : null

  // // GET STORE ID SLUG
  // const storeSlug =
  //   !isStoresDataLoading &&
  //   selectedStore &&
  //   getStoreSlugById(storesData, Number(selectedStore))

  // const handleNavigateToStore = () => {
  //   navigate(`/stores/${storeSlug}`)

  //   scrollToTop()
  // }

  const [plansDropDownActive, setPlansDropDownActive] = useState(false);
  const [dropDownActive, setDropDownActive] = useState(false);
  const [isNavOpen, setIsNavOpen] = useState(false);
  const [isScrolled, setIsScrolled] = useState(false);
  const [windowPosition, setWindowPosition] = useState(0);

  // GET ALL PLANS NAME
  const { data: allPlans, isLoading: isAllPlansLoading } = useQuery<
    TMealPlansData[]
  >(["meal-plans"], () => getPlans());

  const toggleDropDownMenu = () => {
    setDropDownActive((prevState) => !prevState);
  };

  const handlePlansMenuToggle = () => {
    setPlansDropDownActive((prevState) => !prevState);
  };

  const toggleNav = () => {
    setIsNavOpen((prevState) => !prevState);
  };

  // USEEFFECT TO FREE BACKGROUND SCROLLING WHEN NAV IS OPEN ON MOBILE
  useEffect(() => {
    if (isNavOpen && isScrolled) {
      window.document.body.style.overflowY = "hidden";
    } else {
      window.document.body.style.overflowY = "scroll";
    }
  }, [isNavOpen, isScrolled, windowPosition]);

  useEffect(() => {
    window.onscroll = () => {
      setWindowPosition(window.scrollY);
    };

    if (windowPosition >= 45) {
      setIsScrolled(true);
    } else {
      setIsScrolled(false);
    }
  }, [windowPosition]);

  const handleLogOut = useCallback(() => {
    handleAuthState(null);
    navigate("/");
  }, [handleAuthState, navigate]);

  const totalItemsInCart =
    (cartState?.products && cartState?.products?.length > 0
      ? cartState?.products?.length
      : 0) +
    (cartState?.plans && cartState?.plans?.length > 0
      ? cartState?.plans?.length
      : 0);

  return (
    <>
      <div className="sticky top-0 z-10">
        <div className="relative flex justify-center items-center text-center border-b border-gray-100">
          <div className="absolute left-0 w-full h-full bg-[#EBF5EB]"></div>
          <div className="mx-auto py-4 px-6 relative text-[#339E35] text-sm">
            BIG SAVINGS ALERT! Enjoy FREE DELIVERY today!!
          </div>
        </div>
      </div>

      <nav
        className={`md:px-6 lg:px-0 ${styles.navbarContainer} ${
          isScrolled ? styles.invertNavBar : ""
        } ${isNavOpen ? styles.navSolidBg : styles.invertNavBar}`}
      >
        <div className={`lg:container relative ${styles.navbar}`}>
          <div className={`px-4 lg:px-0 ${styles.navBrand}`}>
            <Link
              to={"/"}
              className={styles.navLogoContainer}
              onClick={() => scrollToTop()}
            >
              <img
                className={`${styles.navLogo} xl:w-[82px] xl:h-[82px]`}
                src={Logo}
                alt="logo"
                loading="eager"
              />
            </Link>

            <button className={styles.hamburger} onClick={toggleNav}>
              {isNavOpen ? <VscClose /> : <VscMenu />}
            </button>
          </div>

          <div
            className={`${styles.navItems} ${
              isNavOpen ? styles.navOpen : styles.navClosed
            }`}
          >
            <ul className={styles.navItemsLeft}>
              <li className={styles.navLink}>
                <NavLink
                  onClick={() => scrollToTop()}
                  to={"/menu"}
                  className={({ isActive }) =>
                    isActive ? styles.activeNavLink : styles.inActiveNavLink
                  }
                >
                  Our Menu
                </NavLink>
              </li>

              {user && (
                <li className={styles.navLink}>
                  <NavLink
                    onClick={() => scrollToTop()}
                    to={"/order-history"}
                    className={({ isActive }) =>
                      isActive ? styles.activeNavLink : styles.inActiveNavLink
                    }
                  >
                    Orders
                  </NavLink>
                </li>
              )}

              {allPlans && allPlans.length > 0 && (
                <li className={styles.navLink}>
                  <button
                    className={
                      location.pathname.includes("/plans")
                        ? styles.activeNavLink
                        : styles.inActiveNavLink
                    }
                    onClick={handlePlansMenuToggle}
                  >
                    <span className="pe-2"> All Plans</span>
                    <FiChevronDown
                      className={`${
                        plansDropDownActive
                          ? styles.plansDropDownBtnActive
                          : styles.plansDropDownBtnInactive
                      } ${styles.plansMenuBtn}`}
                    />
                    <ul
                      className={`${
                        plansDropDownActive
                          ? styles.plansDropDownMenuActive
                          : styles.displayNone
                      } ${styles.plansDropDownMenuLinks}`}
                    >
                      {plansDropDownActive &&
                        !isAllPlansLoading &&
                        allPlans?.sort(sortFn).map((plan) => (
                          <li
                            key={plan.slug}
                            className={`${styles.dropDownMenuItem} ${
                              location.pathname.includes(plan.slug)
                                ? styles.activePlanType
                                : ""
                            }`}
                          >
                            <Link
                              className={styles.dropDownMenuLink}
                              to={`/plans/${plan.slug}`}
                              onClick={() => setIsNavOpen(false)}
                              key={plan.slug}
                            >
                              {plan.name}
                            </Link>
                          </li>
                        ))}
                    </ul>
                  </button>
                </li>
              )}

              <li className={styles.navLink}>
                <NavLink
                  to={"/locations"}
                  className={({ isActive }) =>
                    isActive ? styles.activeNavLink : styles.inActiveNavLink
                  }
                >
                  Find Us
                </NavLink>
              </li>

              {/* <li className={styles.navLinkBtn}>
                <Button
                  linkHref="http://valentine.sofreshng.com"
                  linkText="Valentine Store"
                  target
                />
              </li> */}

              {/* <>
              {selectedStore ? (
                <>
                  <li className={styles.navLink}>
                    <button
                      onClick={handleNavigateToStore}
                      className={
                        location.pathname.includes('/stores/')
                          ? styles.activeNavLink
                          : styles.inActiveNavLink
                      }>
                      Store
                    </button>
                  </li>

                  <li className={styles.navLink}>
                    <button
                      onClick={handleChangeStore}
                      className={styles.inActiveNavLink}>
                      Change Store
                    </button>
                  </li>
                </>
              ) : (
                <li className={styles.navLink}>
                  <button
                    onClick={handleSelectStore}
                    className={styles.inActiveNavLink}>
                    Select Store
                  </button>
                </li>
              )}
            </> */}
            </ul>

            <ul className={styles.navItemsRight}>
              <li className={styles.navLinkIcon}>
                <FiSearch />
              </li>

              {totalItemsInCart > 0 && (
                <li className={`${styles.navLinkIcon} ${styles.navCartIcon}`}>
                  <Link
                    onClick={() => scrollToTop()}
                    to={totalItemsInCart > 0 ? "/cart" : "/menu"}
                  >
                    <MdShoppingCart />
                    {cartState?.products?.length > 0 ||
                    cartState?.plans?.length > 0 ? (
                      <span className={styles.navCartBadge}>
                        {totalItemsInCart}
                      </span>
                    ) : (
                      ""
                    )}
                  </Link>
                </li>
              )}

              {user ? (
                <figure className={styles.userAvatarContainer}>
                  <img
                    className={styles.userAvatar}
                    src={userAvatar}
                    alt={`${user.name}'s avatar`}
                  />

                  <figcaption className={styles.userDetails}>
                    <p className={styles.userName}>
                      <span className={styles.userNameGreet}>Hello, </span>
                      {user.name}
                    </p>
                    <button
                      onClick={toggleDropDownMenu}
                      className={styles.dropDownMenu}
                    >
                      <FiChevronDown
                        className={`${
                          dropDownActive
                            ? styles.dropDownBtnActive
                            : styles.dropDownBtnInactive
                        }`}
                      />
                    </button>
                  </figcaption>

                  <ul
                    className={`${
                      dropDownActive
                        ? styles.dropDownMenuActive
                        : styles.displayNone
                    } ${styles.dropDownMenuLinks}`}
                  >
                    <li className={styles.dropDownMenuItem}>
                      <Link
                        className={styles.dropDownMenuLink}
                        to={"/"}
                        onClick={toggleNav}
                      >
                        View Profile
                      </Link>
                    </li>
                    <li className={styles.dropDownMenuItem}>
                      <Link
                        className={styles.dropDownMenuLink}
                        to={"/order-history"}
                        onClick={toggleNav}
                      >
                        Order History
                      </Link>
                    </li>
                    <li className={styles.dropDownMenuItem}>
                      <button
                        className={styles.dropDownMenuLink}
                        onClick={handleLogOut}
                      >
                        Log Out
                      </button>
                    </li>
                  </ul>
                </figure>
              ) : (
                <>
                  {/* <li className={styles.navLinkBtn}>
                  <Button linkHref='/login' linkText={'Sign In'} lightBtn />
                </li> */}

                  <li className={styles.navLinkBtn}>
                    <Button
                      // linkHref='https://chowdeck.com/store/tag/so-fresh?page=tags'
                      linkText="Order Now"
                      onClick={handleOpenFulfilmentModal}
                    />
                    {/* <Button
                    linkHref={`https://chowdeck.com/store/tag/so-fresh?page=tags`}
                    linkText={'Order Now'}
                    // onClick={
                    //   () =>
                    //     navigate(
                    //       'https://chowdeck.com/store/tag/so-fresh?page=tags',
                    //       { replace: true }
                    //     )
                    //   // selectedStore ? handleNavigateToStore : handleSelectStore
                    // }
                  /> */}
                  </li>
                </>
              )}
            </ul>
          </div>
        </div>
      </nav>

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

export default Navbar;
