import about from "../../../../assests/images/AboutPage/about.svg";

const FoundedIn = () => {
  return (
    <section className="bg-white px-[20px] py-[150px]">
      <div className="container">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div className="w-10/12">
            <h2 className="text-[#FD9F28] font-[600] text-[40px] leading-[48px]">
              Founded <span className="text-[#041D05]">In</span>
            </h2>
            <p className="text-[#041D05] font-[400] text-[16px] leading-[29px] mt-6">
              Founded in 2010 as Fruitivegies Limited, before the change of name
              to So Fresh in 2013. Nine years on, So Fresh has become the prime
              and preferred destination for people to make clean, safe,
              nutrient-rich & healthy food choices in Nigeria. We understand
              that nations thrive and succeed on the backdrop of an energetic
              and healthy populace, hence beyond food, we will continue to be at
              the forefront of inspiring and motivating everyone to adopt a
              healthy lifestyle, in support of the achievement of the UN
              Sustainable Development Goals 2 and 3 in Nigeria.
            </p>
          </div>
          <div>
            <img src={about} alt="about" className="w-full" />
          </div>
        </div>
      </div>
    </section>
  );
};

export default FoundedIn;
